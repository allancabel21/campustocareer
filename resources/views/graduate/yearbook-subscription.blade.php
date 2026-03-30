@extends('layouts.dashboard')

@section('title', 'Yearbook Subscription')

@section('content')
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-display font-bold text-gradient mb-3">Yearbook Subscription</h1>
        <p class="text-lg text-gray-600 font-body">Subscribe to receive the latest yearbook edition and access alumni directory</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 p-6 rounded-lg mb-8 shadow-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-600 text-3xl mr-4"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-display font-semibold text-green-900">Success!</h3>
                    <p class="text-green-800 font-body mt-1">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 p-6 rounded-lg mb-8 shadow-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-600 text-3xl mr-4"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-display font-semibold text-red-900">Error!</h3>
                    <p class="text-red-800 font-body mt-1">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Current Subscription Status -->
    @if($currentSubscription)
    <div class="card-enhanced p-8 mb-8 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="p-4 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full mr-6 shadow-lg">
                    <i class="fas fa-book text-white text-3xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-display font-bold text-gray-900">Active Subscription</h2>
                    <p class="text-lg text-gray-600 font-body">Yearbook Subscription</p>
                    <p class="text-sm text-gray-500 font-body">Year: {{ $currentSubscription->yearbook_year ?? date('Y') }}</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-3xl font-display font-bold text-green-600">{{ $currentSubscription->formatted_amount }}</div>
                <div class="text-sm text-gray-500 font-body">Status: {{ $currentSubscription->status_label }}</div>
            </div>
        </div>
        
        <!-- Subscription Benefits -->
        <div class="mt-8">
            <h3 class="text-xl font-display font-semibold text-gray-900 mb-4">Your Benefits</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center text-sm text-gray-700 font-body">
                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    Latest yearbook edition
                </div>
                <div class="flex items-center text-sm text-gray-700 font-body">
                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    Alumni directory access
                </div>
                <div class="flex items-center text-sm text-gray-700 font-body">
                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    Professional photos
                </div>
                <div class="flex items-center text-sm text-gray-700 font-body">
                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    Graduation memories
                </div>
                <div class="flex items-center text-sm text-gray-700 font-body">
                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    Networking opportunities
                </div>
                <div class="flex items-center text-sm text-gray-700 font-body">
                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    Access to exclusive content
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Show pending subscriptions section if there are any -->
    @if($pendingSubscriptions->count() > 0)
    <div class="space-y-6 mb-8">
        @foreach($pendingSubscriptions as $pendingSubscription)
        <div class="bg-gradient-to-r from-yellow-50 to-orange-100 rounded-lg shadow-lg p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-full mr-4">
                        <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Subscription Under Review</h2>
                        <p class="text-gray-600">Yearbook Subscription</p>
                        <p class="text-sm text-gray-500">Status: {{ $pendingSubscription->status_label }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-yellow-600">{{ $pendingSubscription->formatted_amount }}</div>
                    <div class="text-sm text-gray-500">Payment: {{ $pendingSubscription->payment_method_label }}</div>
                </div>
            </div>
            
            @if($pendingSubscription->status === 'pending')
            <div class="mt-6">
                <div class="bg-white rounded-lg p-4 border border-yellow-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Upload Payment Proof</h3>
                    @if(!$pendingSubscription->payment_proof)
                    <p class="text-sm text-gray-600 mb-3">Please upload your payment proof screenshot or photo.</p>
                    <form class="payment-proof-form" data-subscription-id="{{ $pendingSubscription->id }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="payment_proof_{{ $pendingSubscription->id }}" class="block text-sm font-medium text-gray-700 mb-2">Payment Proof (Screenshot/Photo)</label>
                            <input type="file" name="payment_proof" accept="image/*" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            Upload Payment Proof
                        </button>
                    </form>
                    @else
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="text-green-800 font-semibold">✓ Payment proof uploaded successfully</p>
                        <p class="text-sm text-green-700 mt-1">Waiting for admin review...</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
    
    <!-- Subscription Plan -->
    <div class="mb-8">
        <h2 class="text-3xl font-display font-bold text-gray-900 mb-8 text-center">Yearbook Subscription Plan</h2>
        
        <div class="max-w-2xl mx-auto">
            @php
            $hasSubscription = $currentSubscription || $pendingSubscriptions->count() > 0;
            @endphp
            <div class="card-enhanced p-8 transition-all duration-300 {{ $hasSubscription ? 'opacity-50' : '' }}">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-display font-bold text-gray-900 mb-3">Yearbook Subscription</h3>
                    <div class="text-4xl font-display font-bold text-gradient mb-3">₱{{ number_format($subscriptionPricing['amount'], 0) }}</div>
                    <p class="text-gray-600 font-body">{{ $subscriptionPricing['description'] }}</p>
                    @if($hasSubscription)
                    <div class="mt-4 inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold">
                        ✓ You have an active subscription
                    </div>
                    @endif
                </div>
                
                <div class="space-y-4 mb-8">
                    <div class="flex items-center text-sm text-gray-700 font-body">
                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        Latest yearbook edition
                    </div>
                    <div class="flex items-center text-sm text-gray-700 font-body">
                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        Alumni directory access
                    </div>
                    <div class="flex items-center text-sm text-gray-700 font-body">
                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        Professional photos
                    </div>
                    <div class="flex items-center text-sm text-gray-700 font-body">
                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        Graduation memories
                    </div>
                    <div class="flex items-center text-sm text-gray-700 font-body">
                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        Networking opportunities
                    </div>
                    <div class="flex items-center text-sm text-gray-700 font-body">
                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        Access to exclusive content
                    </div>
                </div>
                
                @if($hasSubscription)
                <button disabled
                        class="w-full bg-gray-400 py-4 px-6 text-lg font-display font-semibold cursor-not-allowed text-white">
                    Already Subscribed
                </button>
                @else
                <button onclick="openSubscriptionModal()" 
                        class="w-full btn-primary py-4 px-6 text-lg font-display font-semibold"
                        style="cursor: pointer; pointer-events: auto;">
                    Subscribe Now
                </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Subscription History -->
    @if($subscriptionHistory->count() > 0)
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Subscription History</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($subscriptionHistory as $subscription)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $subscription->yearbook_year ?? date('Y', strtotime($subscription->subscription_date)) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $subscription->formatted_amount }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($subscription->subscription_date)->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($subscription->status === 'verified') bg-green-100 text-green-800
                                @elseif($subscription->status === 'paid') bg-blue-100 text-blue-800
                                @elseif($subscription->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $subscription->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $subscription->payment_method_label }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<!-- Subscription Application Modal -->
<div id="subscriptionModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="card-enhanced max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-display font-bold text-gray-900">Subscribe to Yearbook</h3>
                    <button onclick="closeSubscriptionModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <form id="subscriptionForm" method="POST" action="{{ route('graduate.yearbook-subscription.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Personal Information -->
                    <div class="space-y-4 mb-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-user text-blue-600 mr-2"></i>
                                <div>
                                    <h4 class="text-sm font-semibold text-blue-900">Personal Information</h4>
                                    <p class="text-sm text-blue-700">Please provide your personal details.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="full_name" class="block text-sm font-display font-semibold text-gray-700 mb-2">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" required
                                       value="{{ trim((auth()->user()->graduate->first_name ?? '') . ' ' . (auth()->user()->graduate->middle_name ?? '') . ' ' . (auth()->user()->graduate->last_name ?? '') . ' ' . (auth()->user()->graduate->extension ?? '')) }}"
                                       placeholder="Enter your full name"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="student_id" class="block text-sm font-display font-semibold text-gray-700 mb-2">Student/Alumni ID</label>
                                <input type="text" id="student_id" name="student_id"
                                       value="{{ auth()->user()->graduate->student_id ?? '' }}"
                                       placeholder="Enter your student ID"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="course_degree" class="block text-sm font-display font-semibold text-gray-700 mb-2">Course/Degree *</label>
                                <input type="text" id="course_degree" name="course_degree" required
                                       value="{{ auth()->user()->graduate->program ?? '' }}"
                                       placeholder="Enter your course/degree"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="batch_year" class="block text-sm font-display font-semibold text-gray-700 mb-2">Batch/Year Graduated *</label>
                                <input type="number" id="batch_year" name="batch_year" required
                                       value="{{ auth()->user()->graduate->batch_year ?? '' }}"
                                       placeholder="e.g., 2020"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="yearbook_year" class="block text-sm font-display font-semibold text-gray-700 mb-2">Yearbook Year</label>
                                <input type="number" id="yearbook_year" name="yearbook_year"
                                       value="{{ date('Y') }}"
                                       placeholder="e.g., {{ date('Y') }}"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="date_of_birth" class="block text-sm font-display font-semibold text-gray-700 mb-2">Date of Birth *</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" required
                                       value="{{ auth()->user()->graduate->birth_date ?? '' }}"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="gender" class="block text-sm font-display font-semibold text-gray-700 mb-2">Gender *</label>
                                <select id="gender" name="gender" required class="w-full input-enhanced">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ (auth()->user()->graduate->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ (auth()->user()->graduate->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ (auth()->user()->graduate->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="contact_number" class="block text-sm font-display font-semibold text-gray-700 mb-2">Contact Number *</label>
                                <input type="tel" id="contact_number" name="contact_number" required
                                       value="{{ auth()->user()->graduate->contact_number ?? '' }}"
                                       placeholder="Enter your contact number"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="email_address" class="block text-sm font-display font-semibold text-gray-700 mb-2">Email Address *</label>
                                <input type="email" id="email_address" name="email_address" required
                                       value="{{ auth()->user()->email }}"
                                       placeholder="Enter your email address"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-display font-semibold text-gray-700 mb-2">Address (City/Province/Country) *</label>
                                <textarea id="address" name="address" rows="3" required
                                          placeholder="Enter your complete address"
                                          class="w-full input-enhanced">{{ auth()->user()->graduate->present_address ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Professional Information -->
                    <div class="space-y-4 mb-6">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-briefcase text-green-600 mr-2"></i>
                                <div>
                                    <h4 class="text-sm font-semibold text-green-900">Professional Information</h4>
                                    <p class="text-sm text-green-700">Please provide your current professional details.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="current_occupation" class="block text-sm font-display font-semibold text-gray-700 mb-2">Current Occupation *</label>
                                <input type="text" id="current_occupation" name="current_occupation" required
                                       value="{{ auth()->user()->graduate->current_position ?? '' }}"
                                       placeholder="Enter your current occupation"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="company_organization" class="block text-sm font-display font-semibold text-gray-700 mb-2">Company/Organization</label>
                                <input type="text" id="company_organization" name="company_organization"
                                       value="{{ auth()->user()->graduate->current_company ?? '' }}"
                                       placeholder="Enter your company/organization"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="position_job_title" class="block text-sm font-display font-semibold text-gray-700 mb-2">Position/Job Title</label>
                                <input type="text" id="position_job_title" name="position_job_title"
                                       value="{{ auth()->user()->graduate->current_position ?? '' }}"
                                       placeholder="Enter your position/job title"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div>
                                <label for="industry" class="block text-sm font-display font-semibold text-gray-700 mb-2">Industry</label>
                                <input type="text" id="industry" name="industry"
                                       value="{{ auth()->user()->graduate->employment_sector ?? '' }}"
                                       placeholder="Enter your industry"
                                       class="w-full input-enhanced">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="work_address" class="block text-sm font-display font-semibold text-gray-700 mb-2">Work Address</label>
                                <textarea id="work_address" name="work_address" rows="2"
                                          placeholder="Enter your work address"
                                          class="w-full input-enhanced">{{ auth()->user()->graduate->work_location ?? '' }}</textarea>
                            </div>
                            
                            <div>
                                <label for="years_experience" class="block text-sm font-display font-semibold text-gray-700 mb-2">Years of Experience</label>
                                <select id="years_experience" name="years_experience" class="w-full input-enhanced">
                                    <option value="">Select Experience</option>
                                    <option value="0-1">0-1 years</option>
                                    <option value="2-3">2-3 years</option>
                                    <option value="4-5">4-5 years</option>
                                    <option value="6-10">6-10 years</option>
                                    <option value="11-15">11-15 years</option>
                                    <option value="16-20">16-20 years</option>
                                    <option value="20+">20+ years</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional Details -->
                    <div class="space-y-4 mb-6">
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-star text-purple-600 mr-2"></i>
                                <div>
                                    <h4 class="text-sm font-semibold text-purple-900">Additional Details</h4>
                                    <p class="text-sm text-purple-700">Help us understand your background.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label for="skills_expertise" class="block text-sm font-display font-semibold text-gray-700 mb-2">Skills and Expertise</label>
                            <textarea id="skills_expertise" name="skills_expertise" rows="3"
                                      placeholder="List your key skills and areas of expertise"
                                      class="w-full input-enhanced">{{ auth()->user()->graduate->skills ?? '' }}</textarea>
                        </div>
                        
                        <div>
                            <label for="achievements_awards" class="block text-sm font-display font-semibold text-gray-700 mb-2">Achievements or Awards</label>
                            <textarea id="achievements_awards" name="achievements_awards" rows="3"
                                      placeholder="List any notable achievements or awards"
                                      class="w-full input-enhanced"></textarea>
                        </div>
                        
                        <div>
                            <label for="subscription_reason" class="block text-sm font-display font-semibold text-gray-700 mb-2">Why do you want to subscribe to the yearbook? *</label>
                            <textarea id="subscription_reason" name="subscription_reason" rows="3" required
                                      placeholder="Please tell us why you want to subscribe to the yearbook..."
                                      class="w-full input-enhanced"></textarea>
                        </div>
                    </div>
                    
                    <!-- Payment -->
                    <div class="space-y-4">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-credit-card text-green-600 mr-2"></i>
                                <div>
                                    <h4 class="text-sm font-semibold text-green-900">Payment Information</h4>
                                    <p class="text-sm text-green-700">Please provide your payment details.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="payment_method" class="block text-sm font-display font-semibold text-gray-700 mb-2">Payment Method *</label>
                            <select id="payment_method" name="payment_method" required
                                    class="w-full input-enhanced">
                                <option value="gcash">GCash</option>
                                <option value="paymaya">PayMaya</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="payment_reference" class="block text-sm font-display font-semibold text-gray-700 mb-2">Payment Reference Number</label>
                            <input type="text" id="payment_reference" name="payment_reference"
                                   placeholder="Enter payment reference number"
                                   class="w-full input-enhanced">
                            <p class="text-xs text-gray-500 mt-1 font-body">
                                Please make the payment first and enter the reference number here.
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <label for="payment_proof" class="block text-sm font-display font-semibold text-gray-700 mb-2">Upload Payment Receipt *</label>
                            <input type="file" id="payment_proof" name="payment_proof" accept="image/*,.pdf"
                                   class="w-full input-enhanced" required>
                            <p class="text-xs text-gray-500 mt-1 font-body">
                                Upload a photo or screenshot of your payment receipt. Accepted formats: JPG, PNG, PDF (Max 5MB).
                            </p>
                            <div id="payment_proof_preview" class="mt-3 hidden">
                                <img id="payment_proof_preview_img" src="" alt="Payment Receipt Preview" class="max-w-xs h-auto rounded-lg border border-gray-300">
                            </div>
                        </div>
                        
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mr-2 mt-1"></i>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-yellow-900 mb-2">Payment Instructions</h4>
                                    <div class="text-sm text-yellow-800">
                                        <p class="font-bold text-base mb-2">GCash Number: 09367958992</p>
                                        <p><strong>Gcash account name:</strong> (Alumni Association)</p>
                                        <p class="mt-2 font-semibold">After payment, please upload your payment receipt above.</p>
                                    </div>
                                    <!-- QR Code for GCash payment -->
                                    <div class="mt-4">
                                        <div class="bg-white p-4 rounded-lg border-2 border-yellow-500 inline-block">
                                            <p class="text-xs text-yellow-900 font-semibold mb-2 text-center">Scan to Pay via GCash</p>
                                            <img src="{{ asset('images/mygcash.jpg') }}" alt="GCash QR Code" class="w-64 h-64 mx-auto border border-gray-300 rounded">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end mt-6">
                            <button type="button" onclick="closeSubscriptionModal()" 
                                    class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition-colors font-display font-semibold mr-4">
                                Cancel
                            </button>
                            <button type="submit" 
                                    class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition-colors font-display font-semibold">
                                Submit Subscription
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openSubscriptionModal() {
    const modal = document.getElementById('subscriptionModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeSubscriptionModal() {
    const modal = document.getElementById('subscriptionModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Payment proof upload - handle all forms
document.querySelectorAll('.payment-proof-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const subscriptionId = this.dataset.subscriptionId;
        const submitButton = this.querySelector('button[type="submit"]');
        
        if (!subscriptionId) {
            alert('Error: Subscription not found');
            return;
        }
    
        // Disable submit button and show loading
        submitButton.disabled = true;
        submitButton.textContent = 'Uploading...';
        
        fetch(`/graduate/yearbook-subscription/${subscriptionId}/payment`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Upload response:', data);
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message || 'Error uploading payment proof');
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            alert('Error uploading payment proof: ' + error.message);
        })
        .finally(() => {
            // Re-enable submit button
            submitButton.disabled = false;
            submitButton.textContent = 'Upload Payment Proof';
        });
    });
});

// Payment receipt preview
document.getElementById('payment_proof')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('payment_proof_preview');
    const previewImg = document.getElementById('payment_proof_preview_img');
    
    if (file) {
        // Check file size (5MB max)
        if (file.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB.');
            e.target.value = '';
            preview.classList.add('hidden');
            return;
        }
        
        // Check if it's an image
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else if (file.type === 'application/pdf') {
            // For PDF, show a placeholder
            previewImg.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2YzZjRmNiIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2YjcyODAiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5QREYgRmlsZTwvdGV4dD48L3N2Zz4=';
            preview.classList.remove('hidden');
        } else {
            alert('Please upload an image (JPG, PNG) or PDF file.');
            e.target.value = '';
            preview.classList.add('hidden');
        }
    } else {
        preview.classList.add('hidden');
    }
});
</script>
@endsection



