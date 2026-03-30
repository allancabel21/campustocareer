<?php

namespace App\Http\Controllers;

use App\Models\AlumniSurvey;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AlumniSurveyController extends Controller
{
    use AuthorizesRequests;

    /**
     * Build prefill array from graduate complete profile for the survey form.
     */
    protected function prefillFromProfile($user)
    {
        $g = $user->graduate;
        $prefill = [];
        if (!$g) {
            $prefill['name'] = $user->name ?? '';
            $prefill['email'] = $user->email ?? '';
            return $prefill;
        }
        // Get the most complete name available
        // Priority: Construct from graduate parts (most reliable), then fallback to user name
        $parts = array_filter([
            $g->first_name ?? '',
            $g->middle_name ?? '',
            $g->last_name ?? '',
            $g->extension ?? ''
        ]);
        $constructedName = trim(implode(' ', $parts));
        
        // Use constructed name if available, otherwise use user's name field
        $prefill['name'] = !empty($constructedName) ? $constructedName : ($user->name ?? '');
        $prefill['permanent_address'] = $g->permanent_address ?? $g->present_address ?? $g->address ?? '';
        $prefill['email'] = $user->email ?? '';
        $prefill['telephone'] = $g->phone ?? '';
        $prefill['mobile'] = $g->phone ?? '';
        $prefill['province'] = $g->permanent_province ?? $g->province_region ?? '';
        $prefill['present_occupation'] = $g->current_position ?? '';
        if ($g->civil_status) {
            $map = ['single' => 'Single', 'married' => 'Married', 'widowed' => 'Widow or Widower', 'separated' => 'Separated', 'divorced' => 'Separated'];
            $prefill['civil_status'] = $map[strtolower($g->civil_status)] ?? ucfirst($g->civil_status);
        }
        if ($g->gender) {
            $prefill['sex'] = in_array(strtolower($g->gender), ['male', 'female']) ? ucfirst($g->gender) : ($g->gender === 'other' ? 'Male' : '');
        }
        if ($g->birth_date) {
            $prefill['birthday_month'] = $g->birth_date->format('m');
            $prefill['birthday_day'] = $g->birth_date->format('d');
            $prefill['birthday_year'] = $g->birth_date->format('Y');
        }
        if (in_array($g->current_status, ['employed', 'self_employed'])) {
            $prefill['presently_employed'] = 'Yes';
        } elseif ($g->current_status === 'unemployed') {
            $prefill['presently_employed'] = 'No';
        } else {
            $prefill['presently_employed'] = '';
        }
        // EDUCATIONAL BACKGROUND PREFILL
        // Elementary / High School / Senior High come directly from Complete Profile "Educational Background"
        $prefill['elementary_school'] = $g->elementary_school ?? '';
        $prefill['elementary_year'] = $g->elementary_year ?? '';
        $prefill['elementary_year_start'] = $g->elementary_year_start ?? '';
        $prefill['highschool_school'] = $g->highschool_school ?? '';
        $prefill['highschool_year'] = $g->highschool_year ?? '';
        $prefill['highschool_year_start'] = $g->highschool_year_start ?? '';
        $prefill['seniorhigh_school'] = $g->seniorhigh_school ?? '';
        $prefill['seniorhigh_year'] = $g->seniorhigh_year ?? '';
        $prefill['seniorhigh_year_start'] = $g->seniorhigh_year_start ?? '';

        // College / Degree program – map Complete Profile Educational Background to survey fields.
        // School/college/university name:
        $prefill['college_1'] = $g->college_institution
            ?? ($prefill['college_1'] ?? '');

        // Degree / course:
        $prefill['degree_1'] = $g->college_school
            ?? $g->program
            ?? '';

        $prefill['year_started_1'] = $g->college_year_start ?? '';

        $prefill['year_graduated_1'] = $g->college_year
            ?? $g->graduation_year
            ?? $g->batch_year
            ?? '';

        return $prefill;
    }

    public function create()
    {
        $user = auth()->user();
        $prefill = $this->prefillFromProfile($user);
        return view('graduate.survey.form', ['prefill' => $prefill, 'survey' => null]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $graduateId = optional($user->graduate)->id;

        $responses = $request->input('responses');
        if (!is_array($responses)) {
            $responses = $request->all();
        }

        AlumniSurvey::create([
            'user_id' => $user->id,
            'graduate_id' => $graduateId,
            'responses' => $responses,
            'submitted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('graduate.survey.thankyou')->with('success', 'Survey submitted successfully!');
    }

    /**
     * Show survey index for graduate/graduating: list own submission with Edit/Delete.
     */
    public function indexGraduate()
    {
        $user = auth()->user();
        if (!in_array($user->role, ['graduate', 'graduating'])) {
            abort(403, 'Only graduates and graduating students can access this page.');
        }
        $mySurvey = AlumniSurvey::where('user_id', $user->id)->latest()->first();
        return view('graduate.survey.index', ['mySurvey' => $mySurvey]);
    }

    /**
     * Edit own survey (graduate/graduating only).
     */
    public function edit($id)
    {
        $user = auth()->user();
        if (!in_array($user->role, ['graduate', 'graduating'])) {
            abort(403, 'Only graduates and graduating students can edit their survey.');
        }
        $survey = AlumniSurvey::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $prefill = $this->prefillFromProfile($user);
        return view('graduate.survey.form', ['prefill' => $prefill, 'survey' => $survey]);
    }

    /**
     * Update own survey (graduate/graduating only).
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        if (!in_array($user->role, ['graduate', 'graduating'])) {
            abort(403, 'Only graduates and graduating students can update their survey.');
        }
        $survey = AlumniSurvey::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $responses = $request->input('responses');
        if (!is_array($responses)) {
            $responses = $request->all();
        }
        $survey->update([
            'responses' => $responses,
            'submitted_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('graduate.survey.index')->with('success', 'Survey updated successfully!');
    }

    /**
     * Delete own survey (graduate/graduating only).
     */
    public function destroyGraduate($id)
    {
        $user = auth()->user();
        if (!in_array($user->role, ['graduate', 'graduating'])) {
            abort(403, 'Only graduates and graduating students can delete their survey.');
        }
        $survey = AlumniSurvey::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $survey->delete();
        return redirect()->route('graduate.survey.index')->with('success', 'Survey response deleted.');
    }

    public function thankyou()
    {
        return view('graduate.survey.thankyou');
    }

    public function index()
    {
        // $this->authorize('viewAny', AlumniSurvey::class); // Removed for now
        $surveys = AlumniSurvey::latest()->paginate(20);
        return view('graduate.survey.create', compact('surveys'));
    }

    public function show(AlumniSurvey $survey)
    {
        // $this->authorize('view', $survey); // Removed for now
        return view('admin.surveys.show', compact('survey'));
    }

    public function indexStaff()
    {
        $surveys = AlumniSurvey::with('user')->latest()->paginate(20);
        return view('graduate.survey.create', compact('surveys'));
    }

    public function showStaff(AlumniSurvey $alumniSurvey)
    {
        $alumniSurvey->load('user');
        return view('staff.surveys.show', compact('alumniSurvey'));
    }

    public function indexAdmin()
    {
        $surveys = AlumniSurvey::with(['user', 'graduate'])->latest()->paginate(20);
        return view('admin.surveys.index', compact('surveys'));
    }

    public function showAdmin($id)
    {
        try {
            // Find the survey by ID
            $alumniSurvey = AlumniSurvey::with('user')->findOrFail($id);
            
            \Log::info('Admin viewing survey', [
                'survey_id' => $alumniSurvey->id, 
                'user_id' => $alumniSurvey->user_id,
                'user_name' => $alumniSurvey->user ? $alumniSurvey->user->name : 'No User',
                'responses_count' => is_array($alumniSurvey->responses) ? count($alumniSurvey->responses) : 0,
                'responses_type' => gettype($alumniSurvey->responses)
            ]);
            
            // Debug: Log some response data
            if ($alumniSurvey->responses && is_array($alumniSurvey->responses)) {
                $nonEmptyResponses = array_filter($alumniSurvey->responses, function($value) {
                    return !empty($value);
                });
                \Log::info('Survey responses', [
                    'total_fields' => count($alumniSurvey->responses),
                    'filled_fields' => count($nonEmptyResponses),
                    'sample_data' => array_slice($nonEmptyResponses, 0, 5, true)
                ]);
            } else {
                \Log::warning('Survey responses is not an array', [
                    'survey_id' => $alumniSurvey->id,
                    'responses_value' => $alumniSurvey->responses,
                    'responses_type' => gettype($alumniSurvey->responses)
                ]);
            }
            
            return view('admin.surveys.show', compact('alumniSurvey'));
            
        } catch (\Exception $e) {
            \Log::error('Error loading survey for admin view', [
                'survey_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()->with('error', 'Failed to load survey details: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        \Log::info('Delete method called', ['survey_id' => $id]);
        
        try {
            // Find the survey by ID
            $alumniSurvey = AlumniSurvey::findOrFail($id);
            \Log::info('Survey found', ['survey_id' => $alumniSurvey->id, 'user_id' => $alumniSurvey->user_id]);
            
            // Get user info before deletion for logging
            $user = $alumniSurvey->user;
            $userName = $user ? $user->name : 'Unknown';
            
            \Log::info('About to delete survey', ['survey_id' => $alumniSurvey->id, 'user_name' => $userName]);
            
            // Delete only the survey response (keep the user account)
            $alumniSurvey->delete();
            \Log::info('Survey deleted successfully', ['survey_id' => $alumniSurvey->id]);
            
            \Log::info('Delete operation completed successfully');
            return redirect()->back()->with('success', "Survey response for '{$userName}' deleted successfully. User account preserved.");
            
        } catch (\Exception $e) {
            \Log::error('Delete operation failed', [
                'survey_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()->with('error', 'Failed to delete survey: ' . $e->getMessage());
        }
    }
}


