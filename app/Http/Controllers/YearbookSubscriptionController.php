<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\YearbookSubscription;
use App\Models\Graduate;
use Illuminate\Support\Facades\Storage;

class YearbookSubscriptionController extends Controller
{
    public function index(Request $request)
    {
        // Only allow 'graduating' role users to access this
        if (auth()->user()->role !== 'graduating') {
            abort(403, 'This feature is only available for graduating students.');
        }
        
        $user = auth()->user();
        $graduate = $user->graduate;
        
        // If no graduate record exists, create one with basic info
        if (!$graduate) {
            $graduate = Graduate::create([
                'user_id' => $user->id,
                'student_id' => 'TEMP-' . $user->id,
                'program' => 'To be updated',
                'batch_year' => date('Y'),
                'graduation_date' => now(),
                'first_name' => $user->name,
                'last_name' => '',
            ]);
        }
        
        // Get current subscription
        $currentSubscription = $graduate->yearbookSubscriptions()
            ->where('status', 'verified')
            ->latest()
            ->first();

        // Get subscription history
        $subscriptionHistory = $graduate->yearbookSubscriptions()
            ->orderBy('created_at', 'desc')
            ->get();

        // Get all pending subscriptions
        $pendingSubscriptions = $graduate->yearbookSubscriptions()
            ->whereIn('status', ['pending', 'paid'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get subscription pricing
        $subscriptionPricing = YearbookSubscription::getSubscriptionPricing();

        if ($request->ajax()) {
            return view('graduate.partials.yearbook-subscription', compact('currentSubscription', 'subscriptionHistory', 'pendingSubscriptions', 'subscriptionPricing', 'graduate'));
        }
        
        return view('graduate.yearbook-subscription', compact('currentSubscription', 'subscriptionHistory', 'pendingSubscriptions', 'subscriptionPricing', 'graduate'));
    }

    public function store(Request $request)
    {
        // Only allow 'graduating' role users to access this
        if (auth()->user()->role !== 'graduating') {
            abort(403, 'This feature is only available for graduating students.');
        }
        
        try {
            $user = auth()->user();
            $graduate = $user->graduate;
            
            // If no graduate record exists, create one with basic info
            if (!$graduate) {
                $graduate = Graduate::create([
                    'user_id' => $user->id,
                    'student_id' => 'TEMP-' . $user->id,
                    'program' => 'To be updated',
                    'batch_year' => date('Y'),
                    'graduation_date' => now(),
                    'first_name' => $user->name,
                    'last_name' => '',
                ]);
            }

            $validated = $request->validate([
                'payment_method' => 'required|in:gcash,paymaya,bank_transfer',
                'payment_reference' => 'nullable|string|max:255',
                'payment_proof' => 'required|file|mimes:jpeg,png,jpg,gif,webp,pdf|max:5120',
                'yearbook_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
                
                // Personal Information
                'full_name' => 'required|string|max:255',
                'student_id' => 'nullable|string|max:50',
                'course_degree' => 'required|string|max:255',
                'batch_year' => 'required|integer|min:1900|max:' . date('Y'),
                'date_of_birth' => 'required|date|before:tomorrow',
                'gender' => 'required|in:male,female,other',
                'contact_number' => 'required|string|max:20',
                'email_address' => 'required|email|max:255',
                'address' => 'required|string|max:500',
                
                // Professional Information
                'current_occupation' => 'required|string|max:255',
                'company_organization' => 'nullable|string|max:255',
                'position_job_title' => 'nullable|string|max:255',
                'industry' => 'nullable|string|max:255',
                'work_address' => 'nullable|string|max:500',
                'years_experience' => 'nullable|string|max:20',
                
                // Additional Details
                'skills_expertise' => 'nullable|string|max:1000',
                'achievements_awards' => 'nullable|string|max:1000',
                'subscription_reason' => 'required|string|max:1000',
            ]);

            // Check if user already has a pending subscription
            $existingPending = $graduate->yearbookSubscriptions()
                ->whereIn('status', ['pending', 'paid'])
                ->first();

            if ($existingPending) {
                return back()->with('error', 'You already have a pending yearbook subscription application. Please wait for your current application to be reviewed.');
            }

            // Get subscription pricing
            $pricing = YearbookSubscription::getSubscriptionPricing();

            // Handle payment proof file upload
            $paymentProofPath = null;
            if ($request->hasFile('payment_proof')) {
                $directory = 'payment-proofs';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }
                $paymentProofPath = $request->file('payment_proof')->store($directory, 'public');
            }

            // Update graduate information with comprehensive data
            $graduate->update([
                // Personal Information
                'first_name' => explode(' ', $validated['full_name'])[0] ?? '',
                'last_name' => explode(' ', $validated['full_name'])[count(explode(' ', $validated['full_name'])) - 1] ?? '',
                'student_id' => $validated['student_id'],
                'program' => $validated['course_degree'],
                'batch_year' => $validated['batch_year'],
                'birth_date' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'contact_number' => $validated['contact_number'],
                'present_address' => $validated['address'],
                
                // Professional Information
                'current_position' => $validated['current_occupation'],
                'current_company' => $validated['company_organization'],
                'employment_sector' => $validated['industry'],
                'work_location' => $validated['work_address'],
                'skills' => $validated['skills_expertise'],
            ]);

            // Create comprehensive subscription record
            $subscription = YearbookSubscription::create([
                'graduate_id' => $graduate->id,
                'amount' => $pricing['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_reference' => $validated['payment_reference'],
                'payment_proof' => $paymentProofPath,
                'status' => $paymentProofPath ? 'paid' : 'pending',
                'payment_date' => $paymentProofPath ? now() : null,
                'subscription_date' => now()->toDateString(),
                'yearbook_year' => $validated['yearbook_year'] ?? date('Y'),
                
                // Personal Information
                'full_name' => $validated['full_name'],
                'student_id' => $validated['student_id'],
                'course_degree' => $validated['course_degree'],
                'batch_year' => $validated['batch_year'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'contact_number' => $validated['contact_number'],
                'email_address' => $validated['email_address'],
                'address' => $validated['address'],
                
                // Professional Information
                'current_occupation' => $validated['current_occupation'],
                'company_organization' => $validated['company_organization'],
                'position_job_title' => $validated['position_job_title'],
                'industry' => $validated['industry'],
                'work_address' => $validated['work_address'],
                'years_experience' => $validated['years_experience'],
                
                // Additional Details
                'skills_expertise' => $validated['skills_expertise'],
                'achievements_awards' => $validated['achievements_awards'],
                'subscription_reason' => $validated['subscription_reason'],
            ]);

            $successMessage = $paymentProofPath 
                ? 'Thank you for your yearbook subscription! Your application and payment receipt have been submitted and will be reviewed by the administrator.'
                : 'Thank you for your yearbook subscription! Your application has been submitted and will be reviewed by the administrator.';
            
            return redirect()->route('graduate.yearbook-subscription')
                ->with('success', $successMessage);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in storeYearbookSubscription: ' . json_encode($e->errors()));
            return back()->withInput()->withErrors($e->errors())->with('error', 'Please fix the validation errors and try again.');
        } catch (\Exception $e) {
            \Log::error('Error in storeYearbookSubscription: ' . $e->getMessage());
            return back()->withInput()->with('error', 'An error occurred. Please try again.');
        }
    }

    public function uploadPaymentProof(Request $request, YearbookSubscription $subscription)
    {
        // Only allow 'graduating' role users to access this
        if (auth()->user()->role !== 'graduating') {
            abort(403, 'This feature is only available for graduating students.');
        }
        
        try {
            $user = auth()->user();
            $graduate = $user->graduate;
            
            // If no graduate record exists, create one
            if (!$graduate) {
                $graduate = Graduate::create([
                    'user_id' => $user->id,
                    'student_id' => 'TEMP-' . $user->id,
                    'program' => 'To be updated',
                    'batch_year' => date('Y'),
                    'graduation_date' => now(),
                    'first_name' => $user->name,
                    'last_name' => '',
                ]);
            }
            
            // Check if user owns this subscription
            if ($subscription->graduate_id !== $graduate->id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $validated = $request->validate([
                'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            // Ensure the directory exists
            $directory = 'payment-proofs';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            // Store the payment proof
            $path = $validated['payment_proof']->store($directory, 'public');
            
            if (!$path) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to store the uploaded file.'
                ], 500);
            }
            
            // Update subscription
            $subscription->update([
                'payment_proof' => $path,
                'status' => 'paid',
                'payment_date' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment proof uploaded successfully. Your subscription is now under review.',
                'payment_proof_url' => asset('storage/' . $path)
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Payment proof upload error: ' . $e->getMessage());
            \Log::error('Payment proof upload error trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while uploading the payment proof: ' . $e->getMessage()
            ], 500);
        }
    }
}
