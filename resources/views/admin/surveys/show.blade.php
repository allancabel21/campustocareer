@extends('layouts.dashboard')

@section('title', 'Survey Response Details')

@section('content')
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-display font-bold text-gradient mb-3">Survey Response Details</h1>
                <p class="text-lg text-gray-600 font-body">View detailed survey response from alumni</p>
            </div>
            <a href="{{ route('admin.surveys.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Surveys
            </a>
        </div>
    </div>

    <!-- Survey Header Card -->
    <div class="card-enhanced p-8 mb-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-display font-bold text-gray-900">Response Information</h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                <i class="fas fa-check-circle mr-2"></i>Completed
            </span>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Respondent</label>
                <p class="text-lg font-semibold text-gray-900">{{ $alumniSurvey->user->name ?? 'Unknown' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                <p class="text-lg text-gray-900">{{ $alumniSurvey->user->email ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Submitted</label>
                <p class="text-lg text-gray-900">{{ $alumniSurvey->submitted_at ? $alumniSurvey->submitted_at->format('M d, Y g:i A') : ($alumniSurvey->created_at ? $alumniSurvey->created_at->format('M d, Y g:i A') : 'N/A') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Response ID</label>
                <p class="text-lg font-semibold text-gray-900">#{{ $alumniSurvey->id }}</p>
            </div>
        </div>
    </div>

    <!-- Survey Responses -->
    <div class="card-enhanced p-8">
        <h3 class="text-2xl font-display font-bold text-gray-900 mb-6">Survey Responses</h3>
        
        @if($alumniSurvey->responses && is_array($alumniSurvey->responses) && count($alumniSurvey->responses) > 0)
            <div class="space-y-6">
                @php
                    $sections = [
                        'A. General Information' => ['name', 'permanent_address', 'email', 'telephone', 'mobile', 'birthday_month', 'birthday_day', 'birthday_year', 'province'],
                        'B. Educational Background' => ['degree_1', 'college_1', 'year_graduated_1', 'honors_1', 'degree_2', 'college_2', 'year_graduated_2', 'honors_2', 'degree_3', 'college_3', 'year_graduated_3', 'honors_3'],
                        'C. Professional Examinations' => ['exam_name_1', 'exam_date_1', 'exam_rating_1', 'exam_name_2', 'exam_date_2', 'exam_rating_2', 'exam_name_3', 'exam_date_3', 'exam_rating_3'],
                        'D. Training & Development' => ['course_reasons_other', 'training_title_1', 'training_duration_1', 'training_institution_1', 'training_title_2', 'training_duration_2', 'training_institution_2', 'training_title_3', 'training_duration_3', 'training_institution_3'],
                        'E. Employment Information' => ['advance_reason_other', 'unemployed_reasons_other', 'self_employed_skills', 'present_occupation', 'stay_job_reasons_other', 'accept_job_reasons_other', 'change_job_reasons_other', 'first_job_duration_other', 'how_found_first_job_other', 'time_to_first_job_other', 'useful_competencies_other', 'curriculum_suggestions'],
                        'F. Alumni Contacts' => ['alumni_name_1', 'alumni_address_1', 'alumni_contact_1', 'alumni_name_2', 'alumni_address_2', 'alumni_contact_2', 'alumni_name_3', 'alumni_address_3', 'alumni_contact_3', 'alumni_name_4', 'alumni_address_4', 'alumni_contact_4']
                    ];
                @endphp
                
                @foreach($sections as $sectionTitle => $fields)
                    @php
                        $hasData = false;
                        foreach($fields as $field) {
                            if(isset($alumniSurvey->responses[$field]) && !empty($alumniSurvey->responses[$field])) {
                                $hasData = true;
                                break;
                            }
                        }
                    @endphp
                    
                    @if($hasData)
                        <div class="border border-gray-200 rounded-lg p-6 bg-gray-50">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-300 pb-2">{{ $sectionTitle }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($fields as $field)
                                    @if(isset($alumniSurvey->responses[$field]) && !empty($alumniSurvey->responses[$field]))
                                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                                            <label class="block text-sm font-medium text-gray-700 mb-1 capitalize">
                                                {{ str_replace('_', ' ', $field) }}
                                            </label>
                                            <div class="text-sm text-gray-900">
                                                @if(is_array($alumniSurvey->responses[$field]))
                                                    @if(count($alumniSurvey->responses[$field]) > 0)
                                                        <ul class="list-disc list-inside space-y-1">
                                                            @foreach($alumniSurvey->responses[$field] as $item)
                                                                <li>{{ $item }}</li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <span class="text-gray-500 italic">No responses</span>
                                                    @endif
                                                @else
                                                    {{ $alumniSurvey->responses[$field] }}
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
                
                @php
                    $hasOtherData = false;
                    foreach($alumniSurvey->responses as $key => $value) {
                        $found = false;
                        foreach($sections as $sectionFields) {
                            if(in_array($key, $sectionFields)) {
                                $found = true;
                                break;
                            }
                        }
                        if(!$found && !empty($value)) {
                            $hasOtherData = true;
                            break;
                        }
                    }
                @endphp
                
                @if($hasOtherData)
                    <div class="border border-gray-200 rounded-lg p-6 bg-gray-50">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-300 pb-2">Other Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($alumniSurvey->responses as $key => $value)
                                @php
                                    $found = false;
                                    foreach($sections as $sectionFields) {
                                        if(in_array($key, $sectionFields)) {
                                            $found = true;
                                            break;
                                        }
                                    }
                                @endphp
                                
                                @if(!$found && !empty($value))
                                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                                        <label class="block text-sm font-medium text-gray-700 mb-1 capitalize">
                                            {{ str_replace('_', ' ', $key) }}
                                        </label>
                                        <div class="text-sm text-gray-900">
                                            @if(is_array($value))
                                                @if(count($value) > 0)
                                                    <ul class="list-disc list-inside space-y-1">
                                                        @foreach($value as $item)
                                                            <li>{{ $item }}</li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <span class="text-gray-500 italic">No responses</span>
                                                @endif
                                            @else
                                                {{ $value }}
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-clipboard-list text-gray-400 text-6xl mb-4"></i>
                <p class="text-lg text-gray-600">No survey responses available</p>
            </div>
        @endif
    </div>

    <!-- Actions -->
    <div class="flex justify-end space-x-3 mt-6">
        <a href="{{ route('admin.surveys.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Back to Surveys
        </a>
        <button onclick="deleteSurvey({{ $alumniSurvey->id }})" class="btn-danger">
            <i class="fas fa-trash mr-2"></i>Delete Response
        </button>
    </div>

    <!-- Delete Confirmation Script -->
    <script>
        function deleteSurvey(id) {
            if (confirm('Are you sure you want to delete this survey response? This action cannot be undone.')) {
                fetch(`/admin/surveys/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (response.ok) {
                        window.location.href = '{{ route("admin.surveys.index") }}';
                    } else {
                        alert('Error deleting survey response. Please try again.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting survey response. Please try again.');
                });
            }
        }
    </script>
@endsection
