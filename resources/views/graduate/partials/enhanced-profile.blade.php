@extends('layouts.dashboard')

@section('title', 'Complete Profile')

@section('content')
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-display font-bold text-gradient mb-3">Complete Profile</h1>
        <p class="text-lg text-gray-600 font-body">Complete your profile to help us better understand your current status and career goals</p>
    </div>

    <!-- Profile Picture Section -->
    <div class="card-enhanced p-8 mb-8">
        <h3 class="text-2xl font-display font-bold text-gray-900 mb-6">Profile Picture</h3>
        <div class="flex items-center space-x-8">
            <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center overflow-hidden shadow-lg" id="profile-picture-container">
                @if($graduate && $graduate->profile_picture)
                    <img src="{{ route('graduate.profile.picture.display') }}?v={{ time() }}" alt="Profile Picture" class="w-full h-full object-cover" id="profile-picture-preview" onerror="handleProfilePictureError(this);">
                @else
                    <i class="fas fa-user text-white text-3xl" id="profile-picture-icon"></i>
                @endif
            </div>
            <div>
                <input type="file" id="profile-picture-input" accept="image/*" class="hidden">
                <button onclick="document.getElementById('profile-picture-input').click()" class="btn-primary px-6 py-3">
                    <i class="fas fa-camera mr-2"></i>Change Picture
                </button>
                <p class="text-sm text-gray-500 mt-3 font-body">JPG, PNG or GIF. Max size 2MB.</p>
            </div>
        </div>
    </div>

    <!-- Status Overview Card -->
    <div class="card-enhanced p-8 mb-8 bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500">
        <h3 class="text-2xl font-display font-bold text-gray-900 mb-6">Current Status Overview</h3>
        <div class="flex items-center space-x-6">
            <div class="flex-shrink-0">
                @php
                    $isGraduating = auth()->user()->role === 'graduating' && ($graduate->current_status === 'graduate' || !$graduate->current_status);
                    $statusLabel = $graduate->current_status_label ?? ($isGraduating ? 'Graduating' : 'Graduate');
                @endphp
                <span class="badge-enhanced text-lg
                    @if($graduate->current_status === 'employed') bg-green-100 text-green-800
                    @elseif($graduate->current_status === 'unemployed') bg-red-100 text-red-800
                    @elseif($graduate->current_status === 'undergraduate') bg-blue-100 text-blue-800
                    @elseif($graduate->current_status === 'pursuing_higher_education') bg-purple-100 text-purple-800
                    @elseif($graduate->current_status === 'self_employed') bg-yellow-100 text-yellow-800
                    @elseif($isGraduating) bg-indigo-100 text-indigo-800
                    @else bg-gray-100 text-gray-800 @endif">
                    <i class="fas fa-circle mr-2 text-xs"></i>
                    {{ $statusLabel }}
                </span>
            </div>
            <div class="flex-1">
                @if($graduate->current_status === 'employed' && $graduate->current_position)
                    <p class="text-lg text-gray-700 font-body">{{ $graduate->current_position }} at {{ $graduate->current_company ?? 'Company' }}</p>
                @elseif($graduate->current_status === 'pursuing_higher_education' && $graduate->pursuing_degree)
                    <p class="text-lg text-gray-700 font-body">Pursuing {{ $graduate->pursuing_degree }} at {{ $graduate->institution_name ?? 'Institution' }}</p>
                @elseif($graduate->current_status === 'undergraduate')
                    <p class="text-lg text-gray-700 font-body">Currently studying {{ $graduate->program ?? 'Program' }}</p>
                @elseif($isGraduating)
                    <p class="text-lg text-gray-700 font-body">You are currently graduating. Complete your graduation application to proceed.</p>
                @else
                    <p class="text-lg text-gray-700 font-body">Update your profile to show more details</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Form -->
    <form id="enhanced-profile-form" method="POST" action="{{ route('graduate.profile.update') }}" class="space-y-6">
        @csrf
        
        <!-- Current Status Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user-check text-blue-600 mr-2"></i>
                Current Status
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="current_status" class="block text-sm font-medium text-gray-700 mb-2">What best describes your current situation?</label>
                    <select name="current_status" id="current_status" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" onchange="toggleStatusFields(this.value)">
                        <option value="graduate" {{ $graduate->current_status === 'graduate' ? 'selected' : '' }}>Graduate (Not currently employed or studying)</option>
                        <option value="undergraduate" {{ $graduate->current_status === 'undergraduate' ? 'selected' : '' }}>Undergraduate Student</option>
                        <option value="employed" {{ $graduate->current_status === 'employed' ? 'selected' : '' }}>Employed</option>
                        <option value="unemployed" {{ $graduate->current_status === 'unemployed' ? 'selected' : '' }}>Unemployed (Looking for work)</option>
                        <option value="pursuing_higher_education" {{ $graduate->current_status === 'pursuing_higher_education' ? 'selected' : '' }}>Pursuing Higher Education</option>
                        <option value="self_employed" {{ $graduate->current_status === 'self_employed' ? 'selected' : '' }}>Self-Employed</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Employment Information (shown when employed or self-employed) -->
        <div id="employment-section" class="bg-white rounded-lg shadow p-6" style="display: {{ in_array($graduate->current_status, ['employed', 'self_employed']) ? 'block' : 'none' }}">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-briefcase text-green-600 mr-2"></i>
                Employment Information
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="employment_type" class="block text-sm font-medium text-gray-700 mb-2">Employment Type</label>
                    <select name="employment_type" id="employment_type" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Type</option>
                        <option value="full_time" {{ $graduate->employment_type === 'full_time' ? 'selected' : '' }}>Full-time</option>
                        <option value="part_time" {{ $graduate->employment_type === 'part_time' ? 'selected' : '' }}>Part-time</option>
                        <option value="contract" {{ $graduate->employment_type === 'contract' ? 'selected' : '' }}>Contract</option>
                        <option value="freelance" {{ $graduate->employment_type === 'freelance' ? 'selected' : '' }}>Freelance</option>
                        <option value="internship" {{ $graduate->employment_type === 'internship' ? 'selected' : '' }}>Internship</option>
                        <option value="self_employed" {{ $graduate->employment_type === 'self_employed' ? 'selected' : '' }}>Self-employed</option>
                    </select>
                </div>
                
                <div>
                    <label for="job_level" class="block text-sm font-medium text-gray-700 mb-2">Job Level</label>
                    <select name="job_level" id="job_level" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Level</option>
                        <option value="entry" {{ $graduate->job_level === 'entry' ? 'selected' : '' }}>Entry Level</option>
                        <option value="mid" {{ $graduate->job_level === 'mid' ? 'selected' : '' }}>Mid Level</option>
                        <option value="senior" {{ $graduate->job_level === 'senior' ? 'selected' : '' }}>Senior Level</option>
                        <option value="manager" {{ $graduate->job_level === 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="director" {{ $graduate->job_level === 'director' ? 'selected' : '' }}>Director</option>
                        <option value="executive" {{ $graduate->job_level === 'executive' ? 'selected' : '' }}>Executive</option>
                    </select>
                </div>
                
                <div>
                    <label for="current_position" class="block text-sm font-medium text-gray-700 mb-2">Job Title / Position</label>
                    <input type="text" name="current_position" id="current_position" value="{{ $graduate->current_position ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., Software Developer, Marketing Manager">
                </div>
                
                <div>
                    <label for="current_company" class="block text-sm font-medium text-gray-700 mb-2">Company / Organization</label>
                    <input type="text" name="current_company" id="current_company" value="{{ $graduate->current_company ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., Tech Company Inc., Government Agency">
                </div>
                
                <div>
                    <label for="employment_sector" class="block text-sm font-medium text-gray-700 mb-2">Industry / Sector</label>
                    <select name="employment_sector" id="employment_sector" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Sector</option>
                        <option value="technology" {{ $graduate->employment_sector === 'technology' ? 'selected' : '' }}>Technology</option>
                        <option value="finance" {{ $graduate->employment_sector === 'finance' ? 'selected' : '' }}>Finance</option>
                        <option value="healthcare" {{ $graduate->employment_sector === 'healthcare' ? 'selected' : '' }}>Healthcare</option>
                        <option value="education" {{ $graduate->employment_sector === 'education' ? 'selected' : '' }}>Education</option>
                        <option value="government" {{ $graduate->employment_sector === 'government' ? 'selected' : '' }}>Government</option>
                        <option value="manufacturing" {{ $graduate->employment_sector === 'manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                        <option value="retail" {{ $graduate->employment_sector === 'retail' ? 'selected' : '' }}>Retail</option>
                        <option value="non_profit" {{ $graduate->employment_sector === 'non_profit' ? 'selected' : '' }}>Non-profit</option>
                        <option value="private" {{ $graduate->employment_sector === 'private' ? 'selected' : '' }}>Private Sector</option>
                        <option value="other" {{ $graduate->employment_sector === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                
                <div>
                    <label for="work_location" class="block text-sm font-medium text-gray-700 mb-2">Work Location</label>
                    <input type="text" name="work_location" id="work_location" value="{{ $graduate->work_location ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., Cagayan de Oro City, Remote">
                </div>
                
                <div>
                    <label for="employment_start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                    <input type="date" name="employment_start_date" id="employment_start_date" value="{{ $graduate->employment_start_date ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for="is_remote_work" class="block text-sm font-medium text-gray-700 mb-2">Work Arrangement</label>
                    <select name="is_remote_work" id="is_remote_work" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="0" {{ !$graduate->is_remote_work ? 'selected' : '' }}>On-site</option>
                        <option value="1" {{ $graduate->is_remote_work ? 'selected' : '' }}>Remote</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-6">
                <label for="job_description" class="block text-sm font-medium text-gray-700 mb-2">Job Description</label>
                <textarea name="job_description" id="job_description" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Describe your current role, responsibilities, and key achievements">{{ $graduate->job_description ?? '' }}</textarea>
            </div>
        </div>

        <!-- Education Information (shown when pursuing higher education) -->
        <div id="education-section" class="bg-white rounded-lg shadow p-6" style="display: {{ $graduate->current_status === 'pursuing_higher_education' ? 'block' : 'none' }}">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-graduation-cap text-purple-600 mr-2"></i>
                Higher Education Information
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="pursuing_degree" class="block text-sm font-medium text-gray-700 mb-2">Degree Program</label>
                    <input type="text" name="pursuing_degree" id="pursuing_degree" value="{{ $graduate->pursuing_degree ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., Master of Science in Computer Science">
                </div>
                
                <div>
                    <label for="institution_name" class="block text-sm font-medium text-gray-700 mb-2">Institution</label>
                    <input type="text" name="institution_name" id="institution_name" value="{{ $graduate->institution_name ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., University of the Philippines">
                </div>
                
                <div>
                    <label for="expected_graduation" class="block text-sm font-medium text-gray-700 mb-2">Expected Graduation</label>
                    <input type="date" name="expected_graduation" id="expected_graduation" value="{{ $graduate->expected_graduation ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        <!-- Educational Background Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-school text-indigo-600 mr-2"></i>
                Educational Background
            </h3>
            <p class="text-sm text-gray-600 mb-4">
                Add your educational background. This will be used in your profile and Alumni Survey.
            </p>

            <!-- Summary of saved entries (also updated live by JS) -->
            <div id="edu-summary" class="space-y-2 mb-4 text-sm">
                <div id="edu-summary-empty" class="text-xs text-gray-400 italic"
                     @if(($graduate->elementary_school ?? null) || ($graduate->elementary_year_start ?? null) || ($graduate->elementary_year ?? null)
                       || ($graduate->highschool_school ?? null) || ($graduate->highschool_year_start ?? null) || ($graduate->highschool_year ?? null)
                       || ($graduate->seniorhigh_school ?? null) || ($graduate->seniorhigh_year_start ?? null) || ($graduate->seniorhigh_year ?? null)
                       || ($graduate->college_school ?? null) || ($graduate->college_year_start ?? null) || ($graduate->college_year ?? null)
                       || ($graduate->masteral_school ?? null) || ($graduate->masteral_year_start ?? null) || ($graduate->masteral_year ?? null)
                       || ($graduate->doctoral_school ?? null) || ($graduate->doctoral_year_start ?? null) || ($graduate->doctoral_year ?? null))
                         style="display:none"
                     @endif>
                    No education records added yet. Click "Add Education" to start.
                </div>

                @php
                    $summaryLevels = [
                        'elementary' => ['label' => 'Elementary', 'school' => $graduate->elementary_school ?? null, 'start' => $graduate->elementary_year_start ?? null, 'end' => $graduate->elementary_year ?? null],
                        'highschool' => ['label' => 'High School', 'school' => $graduate->highschool_school ?? null, 'start' => $graduate->highschool_year_start ?? null, 'end' => $graduate->highschool_year ?? null],
                        'seniorhigh' => ['label' => 'Senior High School', 'school' => $graduate->seniorhigh_school ?? null, 'start' => $graduate->seniorhigh_year_start ?? null, 'end' => $graduate->seniorhigh_year ?? null],
                        'college' => ['label' => 'College / Degree Program', 'school' => $graduate->college_institution ?? $graduate->college_school ?? null, 'start' => $graduate->college_year_start ?? null, 'end' => $graduate->college_year ?? null],
                        'masteral' => ['label' => 'Masteral', 'school' => $graduate->masteral_institution ?? $graduate->masteral_school ?? null, 'start' => $graduate->masteral_year_start ?? null, 'end' => $graduate->masteral_year ?? null],
                        'doctoral' => ['label' => 'Doctoral', 'school' => $graduate->doctoral_institution ?? $graduate->doctoral_school ?? null, 'start' => $graduate->doctoral_year_start ?? null, 'end' => $graduate->doctoral_year ?? null],
                    ];
                @endphp

                @foreach($summaryLevels as $key => $info)
                    <div id="edu-summary-{{ $key }}" class="flex items-center justify-between border rounded-md px-3 py-2 bg-gray-50
                        @if(!($info['school'] || $info['start'] || $info['end'])) hidden @endif">
                        <div>
                            <div class="font-medium text-gray-800">{{ $info['label'] }}</div>
                            <div id="edu-summary-{{ $key }}-school" class="text-gray-600">
                                @if($info['school'])
                                    {{ $info['school'] }}
                                @else
                                    <span class="italic text-gray-400">No details provided</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div id="edu-summary-{{ $key }}-years" class="text-gray-500 text-xs whitespace-nowrap">
                                @if($info['start'] || $info['end'])
                                    @if($info['start']) From {{ $info['start'] }} @endif
                                    @if($info['start'] && $info['end']) &ndash; @endif
                                    @if($info['end']) To {{ $info['end'] }} @endif
                                @endif
                            </div>
                            <div class="flex items-center gap-1">
                                <button type="button"
                                        onclick="openEducationModal('{{ $key }}')"
                                        class="text-xs px-2 py-1 rounded border border-indigo-200 text-indigo-700 hover:bg-indigo-50">
                                    Edit
                                </button>
                                <button type="button"
                                        onclick="clearEducationLevel('{{ $key }}')"
                                        class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 hover:bg-red-50">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-center">
                <button type="button"
                        onclick="openEducationModal()"
                        class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg shadow-sm hover:bg-indigo-700 transition-colors text-sm font-medium">
                    <i class="fas fa-plus mr-2"></i>Add Education
                </button>
            </div>

            <!-- Hidden real fields used for saving -->
            <div class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div>
                        <label for="elementary_school" class="block text-sm font-medium text-gray-700 mb-2">Elementary School</label>
                        <input type="text" name="elementary_school" id="elementary_school" value="{{ $graduate->elementary_school ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="elementary_year" class="block text-sm font-medium text-gray-700 mb-2">Elementary Year Graduated</label>
                        <input type="text" name="elementary_year" id="elementary_year" value="{{ $graduate->elementary_year ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="elementary_year_start" class="block text-sm font-medium text-gray-700 mb-2">Elementary Year Started</label>
                        <input type="text" name="elementary_year_start" id="elementary_year_start" value="{{ $graduate->elementary_year_start ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="highschool_school" class="block text-sm font-medium text-gray-700 mb-2">High School</label>
                        <input type="text" name="highschool_school" id="highschool_school" value="{{ $graduate->highschool_school ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="highschool_year" class="block text-sm font-medium text-gray-700 mb-2">High School Year Graduated</label>
                        <input type="text" name="highschool_year" id="highschool_year" value="{{ $graduate->highschool_year ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="highschool_year_start" class="block text-sm font-medium text-gray-700 mb-2">High School Year Started</label>
                        <input type="text" name="highschool_year_start" id="highschool_year_start" value="{{ $graduate->highschool_year_start ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="seniorhigh_school" class="block text-sm font-medium text-gray-700 mb-2">Senior High School</label>
                        <input type="text" name="seniorhigh_school" id="seniorhigh_school" value="{{ $graduate->seniorhigh_school ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="seniorhigh_year" class="block text-sm font-medium text-gray-700 mb-2">Senior High Year Graduated</label>
                        <input type="text" name="seniorhigh_year" id="seniorhigh_year" value="{{ $graduate->seniorhigh_year ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="seniorhigh_year_start" class="block text-sm font-medium text-gray-700 mb-2">Senior High Year Started</label>
                        <input type="text" name="seniorhigh_year_start" id="seniorhigh_year_start" value="{{ $graduate->seniorhigh_year_start ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="college_school" class="block text-sm font-medium text-gray-700 mb-2">College</label>
                        <input type="text" name="college_school" id="college_school" value="{{ $graduate->college_school ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="college_institution" class="block text-sm font-medium text-gray-700 mb-2">College Name of School</label>
                        <input type="text" name="college_institution" id="college_institution" value="{{ $graduate->college_institution ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="college_year" class="block text-sm font-medium text-gray-700 mb-2">College Year Graduated</label>
                        <input type="text" name="college_year" id="college_year" value="{{ $graduate->college_year ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="college_year_start" class="block text-sm font-medium text-gray-700 mb-2">College Year Started</label>
                        <input type="text" name="college_year_start" id="college_year_start" value="{{ $graduate->college_year_start ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="masteral_school" class="block text-sm font-medium text-gray-700 mb-2">Masteral</label>
                        <input type="text" name="masteral_school" id="masteral_school" value="{{ $graduate->masteral_school ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="masteral_institution" class="block text-sm font-medium text-gray-700 mb-2">Masteral Name of School</label>
                        <input type="text" name="masteral_institution" id="masteral_institution" value="{{ $graduate->masteral_institution ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="masteral_year" class="block text-sm font-medium text-gray-700 mb-2">Masteral Year Graduated</label>
                        <input type="text" name="masteral_year" id="masteral_year" value="{{ $graduate->masteral_year ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="masteral_year_start" class="block text-sm font-medium text-gray-700 mb-2">Masteral Year Started</label>
                        <input type="text" name="masteral_year_start" id="masteral_year_start" value="{{ $graduate->masteral_year_start ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="college_units" class="block text-sm font-medium text-gray-700 mb-2">College Units Earned</label>
                        <input type="text" name="college_units" id="college_units" value="{{ $graduate->college_units ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="masteral_units" class="block text-sm font-medium text-gray-700 mb-2">Masteral Units Earned</label>
                        <input type="text" name="masteral_units" id="masteral_units" value="{{ $graduate->masteral_units ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="doctoral_units" class="block text-sm font-medium text-gray-700 mb-2">Doctoral Units Earned</label>
                        <input type="text" name="doctoral_units" id="doctoral_units" value="{{ $graduate->doctoral_units ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="doctoral_school" class="block text-sm font-medium text-gray-700 mb-2">Doctoral</label>
                        <input type="text" name="doctoral_school" id="doctoral_school" value="{{ $graduate->doctoral_school ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="doctoral_institution" class="block text-sm font-medium text-gray-700 mb-2">Doctoral Name of School</label>
                        <input type="text" name="doctoral_institution" id="doctoral_institution" value="{{ $graduate->doctoral_institution ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="doctoral_year" class="block text-sm font-medium text-gray-700 mb-2">Doctoral Year Graduated</label>
                        <input type="text" name="doctoral_year" id="doctoral_year" value="{{ $graduate->doctoral_year ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="doctoral_year_start" class="block text-sm font-medium text-gray-700 mb-2">Doctoral Year Started</label>
                        <input type="text" name="doctoral_year_start" id="doctoral_year_start" value="{{ $graduate->doctoral_year_start ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Career Development Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-line text-orange-600 mr-2"></i>
                Career Development
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="career_goals" class="block text-sm font-medium text-gray-700 mb-2">Career Goals & Aspirations</label>
                    <textarea name="career_goals" id="career_goals" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Describe your career aspirations, where you see yourself in 5 years, and your professional goals">{{ $graduate->career_goals ?? '' }}</textarea>
                </div>
                
                <div>
                    <label for="skills" class="block text-sm font-medium text-gray-700 mb-2">Key Skills & Competencies</label>
                    <textarea name="skills" id="skills" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="List your key skills, technical competencies, programming languages, software tools, etc.">{{ $graduate->skills ?? '' }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Skills with proficiency (for resume)</label>
                    <p class="text-xs text-gray-500 mb-3">Add skills and their proficiency percentage. These will appear on your resume with progress bars.</p>
                    <div id="skills-proficiency-list" class="space-y-3">
                        @php
                            $sp = $graduate->skills_with_proficiency ?? [];
                            if (empty($sp) || !is_array($sp)) {
                                $sp = [
                                    ['name' => 'Communication', 'percentage' => 75],
                                    ['name' => 'Leadership', 'percentage' => 78],
                                    ['name' => 'Problem Solving', 'percentage' => 84],
                                    ['name' => 'Teamwork', 'percentage' => 88],
                                    ['name' => 'Time Management', 'percentage' => 91],
                                ];
                            }
                        @endphp
                        @foreach($sp as $i => $item)
                        <div class="flex flex-wrap gap-3 items-center skill-proficiency-row">
                            <input type="text" name="skills_with_proficiency[{{ $i }}][name]" value="{{ $item['name'] ?? '' }}" placeholder="Skill name" 
                                   class="flex-1 min-w-[140px] px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <input type="number" name="skills_with_proficiency[{{ $i }}][percentage]" value="{{ $item['percentage'] ?? 0 }}" min="0" max="100" placeholder="%" 
                                   class="w-20 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <span class="text-gray-500 text-sm">%</span>
                            <button type="button" onclick="removeSkillProficiencyRow(this)" class="text-red-600 hover:text-red-800 p-1" title="Remove"><i class="fas fa-times"></i></button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="addSkillProficiencyRow()" class="mt-2 text-sm text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fas fa-plus mr-1"></i>Add skill
                    </button>
                </div>
                
                <div>
                    <label for="interests" class="block text-sm font-medium text-gray-700 mb-2">Professional Interests</label>
                    <textarea name="interests" id="interests" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Describe your professional interests, areas of focus, and what you're passionate about in your field">{{ $graduate->interests ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Certificates & Achievements Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-certificate text-yellow-600 mr-2"></i>
                Certificates & Achievements
            </h3>
            
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            @endif

            <!-- Upload Form (handled via JavaScript to avoid nested forms) -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                <h4 class="text-md font-medium text-gray-800 mb-4">Upload New Certificate or Achievement</h4>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="certificate_title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input type="text" id="certificate_title"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="e.g., AWS Certified Solutions Architect, Dean's List Award">
                        </div>
                        <div>
                            <label for="certificate_file" class="block text-sm font-medium text-gray-700 mb-2">Certificate File</label>
                            <input type="file" id="certificate_file" accept="image/*,.pdf,.doc,.docx"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">JPG, PNG, PDF, DOC, DOCX. Max size 5MB.</p>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" id="certificate-upload-button" class="bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700 transition-colors font-medium">
                            <i class="fas fa-upload mr-2"></i>Upload Certificate
                        </button>
                    </div>
                </div>
            </div>

            <!-- Existing Certificates -->
            <div>
                <h4 class="text-md font-medium text-gray-800 mb-4">Your Certificates & Achievements</h4>
                @if($certificates && $certificates->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($certificates as $certificate)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow bg-white">
                                <div class="flex items-start justify-between mb-3">
                                    <h5 class="font-semibold text-gray-900 flex-1">{{ $certificate->title }}</h5>
                                    <button onclick="deleteCertificate({{ $certificate->id }})" 
                                            class="text-red-600 hover:text-red-800 ml-2" 
                                            title="Delete certificate">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <div class="mt-3">
                                    @php
                                        $extension = strtolower(pathinfo($certificate->file_path, PATHINFO_EXTENSION));
                                        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    @endphp
                                    
                                    @if($isImage)
                                        <a href="{{ route('graduate.profile.certificates.file', $certificate->id) }}" target="_blank" 
                                           class="block rounded-lg overflow-hidden border border-gray-200 hover:border-blue-500 transition-colors">
                                            <img src="{{ route('graduate.profile.certificates.file', $certificate->id) }}" 
                                                 alt="{{ $certificate->title }}" 
                                                 class="w-full h-48 object-cover">
                                        </a>
                                    @else
                                        <a href="{{ route('graduate.profile.certificates.file', $certificate->id) }}" target="_blank"
                                           class="flex items-center justify-center p-8 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 transition-colors bg-gray-50">
                                            <div class="text-center">
                                                <i class="fas fa-file text-4xl text-gray-400 mb-2"></i>
                                                <p class="text-sm text-gray-600 font-medium">{{ strtoupper($extension) }} File</p>
                                                <p class="text-xs text-gray-500 mt-1">Click to view</p>
                                            </div>
                                        </a>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-calendar mr-1"></i>
                                    Uploaded {{ $certificate->created_at->format('M d, Y') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                        <i class="fas fa-certificate text-4xl text-gray-400 mb-3"></i>
                        <p class="text-gray-600">No certificates uploaded yet.</p>
                        <p class="text-sm text-gray-500 mt-1">Upload your certificates and achievements to showcase your accomplishments!</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Personal Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-id-card text-purple-600 mr-2"></i>
                Personal Information
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                    <input type="text" name="first_name" id="first_name" value="{{ $graduate->first_name ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter first name">
                </div>
                
                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                    <input type="text" name="last_name" id="last_name" value="{{ $graduate->last_name ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter last name">
                </div>
                
                <div>
                    <label for="middle_name" class="block text-sm font-medium text-gray-700 mb-2">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" value="{{ $graduate->middle_name ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter middle name">
                </div>
                
                <div>
                    <label for="extension" class="block text-sm font-medium text-gray-700 mb-2">Name Extension (Jr., Sr., III, etc.)</label>
                    <input type="text" name="extension" id="extension" value="{{ $graduate->extension ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., Jr., Sr., III">
                </div>
                
                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                    <select name="gender" id="gender" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Gender</option>
                        <option value="male" {{ $graduate->gender === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ $graduate->gender === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ $graduate->gender === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                
                <div>
                    <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                    <input type="date" name="birth_date" id="birth_date" value="{{ $graduate->birth_date ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for="place_of_birth" class="block text-sm font-medium text-gray-700 mb-2">Place of Birth</label>
                    <input type="text" name="place_of_birth" id="place_of_birth" value="{{ $graduate->place_of_birth ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter place of birth">
                </div>
                
                <div>
                    <label for="civil_status" class="block text-sm font-medium text-gray-700 mb-2">Civil Status</label>
                    <select name="civil_status" id="civil_status" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Civil Status</option>
                        <option value="single" {{ $graduate->civil_status === 'single' ? 'selected' : '' }}>Single</option>
                        <option value="married" {{ $graduate->civil_status === 'married' ? 'selected' : '' }}>Married</option>
                        <option value="widowed" {{ $graduate->civil_status === 'widowed' ? 'selected' : '' }}>Widowed</option>
                        <option value="divorced" {{ $graduate->civil_status === 'divorced' ? 'selected' : '' }}>Divorced</option>
                        <option value="separated" {{ $graduate->civil_status === 'separated' ? 'selected' : '' }}>Separated</option>
                    </select>
                </div>
                
                <div>
                    <label for="nationality" class="block text-sm font-medium text-gray-700 mb-2">Nationality</label>
                    <input type="text" name="nationality" id="nationality" value="{{ $graduate->nationality ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter nationality">
                </div>
                
                <div>
                    <label for="religion" class="block text-sm font-medium text-gray-700 mb-2">Religion</label>
                    <input type="text" name="religion" id="religion" value="{{ $graduate->religion ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter religion">
                </div>
                
                <div>
                    <label for="blood_type" class="block text-sm font-medium text-gray-700 mb-2">Blood Type</label>
                    <select name="blood_type" id="blood_type" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Blood Type</option>
                        <option value="A+" {{ $graduate->blood_type === 'A+' ? 'selected' : '' }}>A+</option>
                        <option value="A-" {{ $graduate->blood_type === 'A-' ? 'selected' : '' }}>A-</option>
                        <option value="B+" {{ $graduate->blood_type === 'B+' ? 'selected' : '' }}>B+</option>
                        <option value="B-" {{ $graduate->blood_type === 'B-' ? 'selected' : '' }}>B-</option>
                        <option value="AB+" {{ $graduate->blood_type === 'AB+' ? 'selected' : '' }}>AB+</option>
                        <option value="AB-" {{ $graduate->blood_type === 'AB-' ? 'selected' : '' }}>AB-</option>
                        <option value="O+" {{ $graduate->blood_type === 'O+' ? 'selected' : '' }}>O+</option>
                        <option value="O-" {{ $graduate->blood_type === 'O-' ? 'selected' : '' }}>O-</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Family Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-users text-green-600 mr-2"></i>
                Family Information
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="father_name" class="block text-sm font-medium text-gray-700 mb-2">Father's Name</label>
                    <input type="text" name="father_name" id="father_name" value="{{ $graduate->father_name ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter father's full name">
                </div>
                
                <div>
                    <label for="mother_name" class="block text-sm font-medium text-gray-700 mb-2">Mother's Name</label>
                    <input type="text" name="mother_name" id="mother_name" value="{{ $graduate->mother_name ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter mother's full name">
                </div>
            </div>
        </div>

        <!-- Address Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-map-marker-alt text-orange-600 mr-2"></i>
                Address Information
            </h3>
            
            <div class="space-y-6">
                <div>
                    <h4 class="text-md font-medium text-gray-800 mb-3">Present Address</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="present_address" class="block text-sm font-medium text-gray-700 mb-2">Complete Address</label>
                            <textarea name="present_address" id="present_address" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Enter complete present address">{{ $graduate->present_address ?? '' }}</textarea>
                        </div>
                        <div>
                            <label for="municipality_city" class="block text-sm font-medium text-gray-700 mb-2">City/Municipality</label>
                            <input type="text" name="municipality_city" id="municipality_city" value="{{ $graduate->municipality_city ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter city or municipality">
                        </div>
                        <div>
                            <label for="province_region" class="block text-sm font-medium text-gray-700 mb-2">Province/Region</label>
                            <input type="text" name="province_region" id="province_region" value="{{ $graduate->province_region ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter province or region">
                        </div>
                        <div>
                            <label for="barangay" class="block text-sm font-medium text-gray-700 mb-2">Barangay</label>
                            <input type="text" name="barangay" id="barangay" value="{{ $graduate->barangay ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter barangay">
                        </div>
                        <div>
                            <label for="zip_code" class="block text-sm font-medium text-gray-700 mb-2">ZIP Code</label>
                            <input type="text" name="zip_code" id="zip_code" value="{{ $graduate->zip_code ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter ZIP code">
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-md font-medium text-gray-800 mb-3">Permanent Address</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="permanent_address" class="block text-sm font-medium text-gray-700 mb-2">Complete Address</label>
                            <textarea name="permanent_address" id="permanent_address" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Enter complete permanent address">{{ $graduate->permanent_address ?? '' }}</textarea>
                        </div>
                        <div>
                            <label for="permanent_city" class="block text-sm font-medium text-gray-700 mb-2">City/Municipality</label>
                            <input type="text" name="permanent_city" id="permanent_city" value="{{ $graduate->permanent_city ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter city or municipality">
                        </div>
                        <div>
                            <label for="permanent_province" class="block text-sm font-medium text-gray-700 mb-2">Province/Region</label>
                            <input type="text" name="permanent_province" id="permanent_province" value="{{ $graduate->permanent_province ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter province or region">
                        </div>
                        <div>
                            <label for="permanent_barangay" class="block text-sm font-medium text-gray-700 mb-2">Barangay</label>
                            <input type="text" name="permanent_barangay" id="permanent_barangay" value="{{ $graduate->permanent_barangay ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter barangay">
                        </div>
                        <div>
                            <label for="permanent_zip_code" class="block text-sm font-medium text-gray-700 mb-2">ZIP Code</label>
                            <input type="text" name="permanent_zip_code" id="permanent_zip_code" value="{{ $graduate->permanent_zip_code ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter ZIP code">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Information (always shown) -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-university text-blue-600 mr-2"></i>
                Academic Information
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                    <input type="text" name="student_id" id="student_id" value="{{ $graduate->student_id ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., 2020-12345">
                </div>
                
                <div>
                    <label for="program" class="block text-sm font-medium text-gray-700 mb-2">Program</label>
                    <select name="program" id="program" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Program</option>
                        <option value="Bachelor of Science in Information Technology" {{ $graduate->program === 'Bachelor of Science in Information Technology' ? 'selected' : '' }}>Bachelor of Science in Information Technology</option>
                        <option value="Bachelor of Science in Computer Science" {{ $graduate->program === 'Bachelor of Science in Computer Science' ? 'selected' : '' }}>Bachelor of Science in Computer Science</option>
                        <option value="Bachelor of Science in Information Systems" {{ $graduate->program === 'Bachelor of Science in Information Systems' ? 'selected' : '' }}>Bachelor of Science in Information Systems</option>
                        <option value="Bachelor of Science in Computer Engineering" {{ $graduate->program === 'Bachelor of Science in Computer Engineering' ? 'selected' : '' }}>Bachelor of Science in Computer Engineering</option>
                    </select>
                </div>
                
                <div>
                    <label for="batch_year" class="block text-sm font-medium text-gray-700 mb-2">Batch Year</label>
                    <input type="number" name="batch_year" id="batch_year" value="{{ $graduate->batch_year ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., 2024" min="2000" max="2030">
                </div>
                
                <div>
                    <label for="graduation_year" class="block text-sm font-medium text-gray-700 mb-2">Year Graduated</label>
                    <input type="number" name="graduation_year" id="graduation_year" value="{{ $graduate->graduation_year ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., 2023" min="1950" max="2030">
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-address-book text-green-600 mr-2"></i>
                Contact Information
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="contact_number" class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" value="{{ $graduate->contact_number ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., +63 912 345 6789">
                </div>
                
                <div>
                    <label for="linkedin_profile" class="block text-sm font-medium text-gray-700 mb-2">LinkedIn Profile</label>
                    <input type="url" name="linkedin_profile" id="linkedin_profile" value="{{ $graduate->linkedin_profile ?? '' }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="https://linkedin.com/in/yourprofile">
                </div>
            </div>
            
            <div class="mt-6">
                <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio / About Me</label>
                <textarea name="bio" id="bio" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Tell us about yourself, your background, and what makes you unique">{{ $graduate->bio ?? '' }}</textarea>
            </div>
        </div>

        <!-- Languages (for resume) -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-globe text-blue-600 mr-2"></i>
                Languages (for resume)
            </h3>
            <p class="text-sm text-gray-500 mb-4">Languages you speak and proficiency level. These appear in your resume.</p>
            <div id="languages-proficiency-list" class="space-y-3">
                @php
                    $langItems = $graduate->languages_with_proficiency ?? [];
                    if (empty($langItems)) {
                        $langItems = [
                            ['name' => 'Filipino', 'proficiency' => 'Native'],
                            ['name' => 'English', 'proficiency' => 'Fluent'],
                        ];
                    }
                    $proficiencyOptions = ['Native', 'Fluent', 'Advanced', 'Intermediate', 'Basic', 'Limited'];
                @endphp
                @foreach($langItems as $i => $item)
                <div class="flex flex-wrap gap-3 items-center language-proficiency-row">
                    <input type="text" name="languages_with_proficiency[{{ $i }}][name]" value="{{ $item['name'] ?? '' }}" placeholder="Language (e.g. Filipino, English)"
                           class="flex-1 min-w-[140px] px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <select name="languages_with_proficiency[{{ $i }}][proficiency]" class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @foreach($proficiencyOptions as $opt)
                            <option value="{{ $opt }}" {{ ($item['proficiency'] ?? '') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                    <button type="button" onclick="removeLanguageProficiencyRow(this)" class="text-red-600 hover:text-red-800 p-1" title="Remove"><i class="fas fa-times"></i></button>
                </div>
                @endforeach
            </div>
            <button type="button" onclick="addLanguageProficiencyRow()" class="mt-3 text-blue-600 hover:text-blue-800 text-sm font-medium">
                <i class="fas fa-plus mr-1"></i>Add language
            </button>
        </div>

        <!-- Password Change Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-lock text-red-600 mr-2"></i>
                Change Password
            </h3>
            
            <form id="password-change-form" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                        <input type="password" name="current_password" id="current_password" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter current password">
                    </div>
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                        <input type="password" name="new_password" id="new_password" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter new password">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Confirm new password">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors font-medium">
                        <i class="fas fa-key mr-2"></i>Change Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" form="enhanced-profile-form" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                <i class="fas fa-save mr-2"></i>Save Profile Information
            </button>
        </div>
    </form>
</div>

<!-- Education Details Modal (for Educational Background) -->
<div id="education-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden z-40">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4">
            <div class="p-6 border-b flex items-center justify-between">
                <h3 class="text-xl font-display font-bold text-gray-900">Education Details</h3>
                <button type="button" onclick="closeEducationModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label for="edu_level" class="block text-sm font-medium text-gray-700 mb-2">Level</label>
                    <select id="edu_level"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            onchange="loadEducationFromHidden()">
                        <option value="elementary">Elementary</option>
                        <option value="highschool">Secondary / High School</option>
                        <option value="seniorhigh">Senior High School</option>
                        <option value="college">College</option>
                        <option value="masteral">Masteral</option>
                        <option value="doctoral">Doctoral</option>
                    </select>
                </div>
                <div>
                    <label id="edu_school_label" for="edu_school_name" class="block text-sm font-medium text-gray-700 mb-2">Name of School</label>
                    <input type="text" id="edu_school_name"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Enter school name">
                </div>
                <div id="edu_degree_container" class="hidden">
                    <label for="edu_degree" class="block text-sm font-medium text-gray-700 mb-2">Degree Program</label>
                    <input type="text" id="edu_degree"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="e.g., BS in Information Technology">
                </div>
                <div id="edu_units_container" class="hidden">
                    <label for="edu_units" class="block text-sm font-medium text-gray-700 mb-2">Units Earned</label>
                    <input type="text" id="edu_units"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="e.g., 120">
                </div>
                <div>
                    <label for="edu_year_started" class="block text-sm font-medium text-gray-700 mb-2">Year Started</label>
                    <input type="text" id="edu_year_started"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="e.g., 2012">
                </div>
                <div>
                    <label for="edu_year_graduated" class="block text-sm font-medium text-gray-700 mb-2">Year Graduated</label>
                    <input type="text" id="edu_year_graduated"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="e.g., 2016">
                </div>
            </div>
            <div class="px-6 pb-6 pt-2 flex justify-end space-x-3">
                <button type="button"
                        onclick="closeEducationModal()"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-medium">
                    Cancel
                </button>
                <button type="button"
                        onclick="saveEducationToHidden()"
                        class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-medium">
                    <i class="fas fa-paper-plane mr-1"></i>Submit
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Skills with proficiency: add/remove rows
function addSkillProficiencyRow() {
    const list = document.getElementById('skills-proficiency-list');
    const n = list.querySelectorAll('.skill-proficiency-row').length;
    const div = document.createElement('div');
    div.className = 'flex flex-wrap gap-3 items-center skill-proficiency-row';
    div.innerHTML = '<input type="text" name="skills_with_proficiency[' + n + '][name]" value="" placeholder="Skill name" class="flex-1 min-w-[140px] px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">' +
        '<input type="number" name="skills_with_proficiency[' + n + '][percentage]" value="0" min="0" max="100" placeholder="%" class="w-20 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">' +
        '<span class="text-gray-500 text-sm">%</span>' +
        '<button type="button" onclick="removeSkillProficiencyRow(this)" class="text-red-600 hover:text-red-800 p-1" title="Remove"><i class="fas fa-times"></i></button>';
    list.appendChild(div);
}
function removeSkillProficiencyRow(btn) {
    const list = document.getElementById('skills-proficiency-list');
    if (list.querySelectorAll('.skill-proficiency-row').length <= 1) return;
    btn.closest('.skill-proficiency-row').remove();
    // Renumber name attributes so indices are consecutive
    list.querySelectorAll('.skill-proficiency-row').forEach((row, i) => {
        row.querySelector('input[type="text"]').name = 'skills_with_proficiency[' + i + '][name]';
        row.querySelector('input[type="number"]').name = 'skills_with_proficiency[' + i + '][percentage]';
    });
}

// Languages with proficiency: add/remove rows
function addLanguageProficiencyRow() {
    const list = document.getElementById('languages-proficiency-list');
    const n = list.querySelectorAll('.language-proficiency-row').length;
    const opts = ['Native', 'Fluent', 'Advanced', 'Intermediate', 'Basic', 'Limited'];
    const selectHtml = opts.map(o => '<option value="' + o + '">' + o + '</option>').join('');
    const div = document.createElement('div');
    div.className = 'flex flex-wrap gap-3 items-center language-proficiency-row';
    div.innerHTML = '<input type="text" name="languages_with_proficiency[' + n + '][name]" value="" placeholder="Language (e.g. Filipino, English)" class="flex-1 min-w-[140px] px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">' +
        '<select name="languages_with_proficiency[' + n + '][proficiency]" class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">' + selectHtml + '</select>' +
        '<button type="button" onclick="removeLanguageProficiencyRow(this)" class="text-red-600 hover:text-red-800 p-1" title="Remove"><i class="fas fa-times"></i></button>';
    list.appendChild(div);
}
function removeLanguageProficiencyRow(btn) {
    const list = document.getElementById('languages-proficiency-list');
    if (list.querySelectorAll('.language-proficiency-row').length <= 1) return;
    btn.closest('.language-proficiency-row').remove();
    list.querySelectorAll('.language-proficiency-row').forEach((row, i) => {
        row.querySelector('input[type="text"]').name = 'languages_with_proficiency[' + i + '][name]';
        row.querySelector('select').name = 'languages_with_proficiency[' + i + '][proficiency]';
    });
}

// Toggle status-specific fields
function toggleStatusFields(status) {
    const employmentSection = document.getElementById('employment-section');
    const educationSection = document.getElementById('education-section');
    
    // Hide all sections first
    employmentSection.style.display = 'none';
    educationSection.style.display = 'none';
    
    // Show relevant sections based on status
    if (status === 'employed' || status === 'self_employed') {
        employmentSection.style.display = 'block';
    } else if (status === 'pursuing_higher_education') {
        educationSection.style.display = 'block';
    }
}

// Handle profile picture loading errors
function handleProfilePictureError(img) {
    console.error('Profile picture failed to load:', img.src);
    img.style.display = 'none';
    const container = img.parentElement;
    if (!container.querySelector('#profile-picture-icon')) {
        container.innerHTML = '<i class="fas fa-user text-white text-3xl" id="profile-picture-icon"></i>';
    }
}

// Profile picture upload
const profilePictureInput = document.getElementById('profile-picture-input');
if (profilePictureInput) {
    profilePictureInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) {
            return;
        }
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            e.target.value = ''; // Clear the input
            return;
        }
        
        // Validate file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB.');
            e.target.value = ''; // Clear the input
            return;
        }
        
        const formData = new FormData();
        formData.append('profile_picture', file);
        
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            formData.append('_token', csrfToken.getAttribute('content'));
        }
        
        // Show loading state
        const button = document.querySelector('button[onclick*="profile-picture-input"]');
        if (button) {
            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
        }
        
        fetch('{{ route("graduate.profile.picture") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Upload failed');
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Upload response:', data);
            if (data.success) {
                console.log('Upload successful!');
                console.log('Image URL:', data.profile_picture_url);
                console.log('File exists:', data.file_exists);
                console.log('Path:', data.path);
                
                // Update the image immediately without reload
                const profilePreview = document.getElementById('profile-picture-preview');
                const profileContainer = document.getElementById('profile-picture-container');
                if (profilePreview && data.profile_picture_url) {
                    profilePreview.src = data.profile_picture_url + '?v=' + new Date().getTime();
                    profilePreview.style.display = 'block';
                    // Remove icon if it exists
                    const icon = profileContainer.querySelector('#profile-picture-icon');
                    if (icon) {
                        icon.remove();
                    }
                } else if (profileContainer && data.profile_picture_url) {
                    // Create new image element if preview doesn't exist
                    const newImg = document.createElement('img');
                    newImg.src = data.profile_picture_url + '?v=' + new Date().getTime();
                    newImg.alt = 'Profile Picture';
                    newImg.className = 'w-full h-full object-cover';
                    newImg.id = 'profile-picture-preview';
                    newImg.onerror = function() { handleProfilePictureError(this); };
                    profileContainer.innerHTML = '';
                    profileContainer.appendChild(newImg);
                }
                
                // Show success message
                alert('Profile picture uploaded successfully!');
                
                // Optional: Reload after a short delay to ensure all views are updated
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            } else {
                alert('Error: ' + (data.message || 'Failed to upload profile picture'));
                if (button) {
                    button.disabled = false;
                    button.innerHTML = '<i class="fas fa-camera mr-2"></i>Change Picture';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error uploading profile picture: ' + error.message);
        })
        .finally(() => {
            // Reset button state
            if (button) {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-camera mr-2"></i>Change Picture';
            }
            // Clear the input
            e.target.value = '';
        });
    });
}

// Form submission with loading state
document.getElementById('enhanced-profile-form').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
    submitBtn.disabled = true;
    
    // Re-enable button after 5 seconds as fallback
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// Password change form submission
document.getElementById('password-change-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Changing...';
    submitBtn.disabled = true;
    
    fetch('{{ route("graduate.profile.change-password") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Password changed successfully!');
            // Clear the form
            this.reset();
        } else {
            let errorMessage = data.message || 'Error changing password';
            if (data.errors) {
                errorMessage += '\n\nValidation errors:\n';
                for (const field in data.errors) {
                    errorMessage += `- ${field}: ${data.errors[field].join(', ')}\n`;
                }
            }
            alert(errorMessage);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error changing password. Please try again.');
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Certificate upload (handled via JavaScript to avoid nested forms)
const certificateUploadButton = document.getElementById('certificate-upload-button');
if (certificateUploadButton) {
    certificateUploadButton.addEventListener('click', function () {
        const titleInput = document.getElementById('certificate_title');
        const fileInput = document.getElementById('certificate_file');

        if (!titleInput.value.trim()) {
            alert('Please enter a title for your certificate.');
            return;
        }

        if (!fileInput.files.length) {
            alert('Please choose a certificate file to upload.');
            return;
        }

        const file = fileInput.files[0];
        if (file.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB.');
            return;
        }

        const formData = new FormData();
        formData.append('title', titleInput.value.trim());
        formData.append('certificate_file', file);

        const submitBtn = certificateUploadButton;
        const originalText = submitBtn.innerHTML;

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
        submitBtn.disabled = true;

        fetch('{{ route("graduate.profile.certificates.upload") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }
                return response.json();
            })
            .then(data => {
                if (data) {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to upload certificate'));
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error uploading certificate. Please try again.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
    });
}

// Delete certificate function
function deleteCertificate(id) {
    if (!confirm('Are you sure you want to delete this certificate? This action cannot be undone.')) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("graduate.profile.certificates.delete", ":id") }}'.replace(':id', id);
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfInput);
    
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'DELETE';
    form.appendChild(methodInput);
    
    document.body.appendChild(form);
    form.submit();
}

// Education modal helpers
function openEducationModal(levelKey) {
    const modal = document.getElementById('education-modal');
    if (!modal) return;
    modal.classList.remove('hidden');
    const levelSelect = document.getElementById('edu_level');
    if (levelSelect) {
        if (levelKey) {
            levelSelect.value = levelKey;
        } else if (!levelSelect.value) {
            levelSelect.value = 'elementary';
        }
    }
    loadEducationFromHidden();
}

function closeEducationModal() {
    const modal = document.getElementById('education-modal');
    if (!modal) return;
    modal.classList.add('hidden');
}

function loadEducationFromHidden() {
    const levelSelect = document.getElementById('edu_level');
    const schoolInput = document.getElementById('edu_school_name');
    const yearInput = document.getElementById('edu_year_graduated');
    const yearStartInput = document.getElementById('edu_year_started');
    const degreeContainer = document.getElementById('edu_degree_container');
    const degreeInput = document.getElementById('edu_degree');
    const unitsContainer = document.getElementById('edu_units_container');
    const unitsInput = document.getElementById('edu_units');
    if (!levelSelect || !schoolInput || !yearInput || !yearStartInput) return;

    const level = levelSelect.value || 'elementary';

    // Show Degree Program and Units Earned only for college/masteral/doctoral
    if (degreeContainer && degreeInput) {
        if (level === 'college' || level === 'masteral' || level === 'doctoral') {
            degreeContainer.classList.remove('hidden');
        } else {
            degreeContainer.classList.add('hidden');
            degreeInput.value = '';
        }
    }

    // Show Units Earned only for college/masteral/doctoral
    if (unitsContainer && unitsInput) {
        if (level === 'college' || level === 'masteral' || level === 'doctoral') {
            unitsContainer.classList.remove('hidden');
        } else {
            unitsContainer.classList.add('hidden');
            unitsInput.value = '';
        }
    }
    const mapping = {
        elementary: { school: 'elementary_school', year: 'elementary_year', start: 'elementary_year_start' },
        highschool: { school: 'highschool_school', year: 'highschool_year', start: 'highschool_year_start' },
        seniorhigh: { school: 'seniorhigh_school', year: 'seniorhigh_year', start: 'seniorhigh_year_start' },
        college: { school: 'college_institution', degree: 'college_school', year: 'college_year', start: 'college_year_start', units: 'college_units' },
        masteral: { school: 'masteral_institution', degree: 'masteral_school', year: 'masteral_year', start: 'masteral_year_start', units: 'masteral_units' },
        doctoral: { school: 'doctoral_institution', degree: 'doctoral_school', year: 'doctoral_year', start: 'doctoral_year_start', units: 'doctoral_units' },
    };

    const ids = mapping[level];
    if (!ids) return;

    const hiddenSchool = document.getElementById(ids.school);
    const hiddenDegree = ids.degree ? document.getElementById(ids.degree) : null;
    const hiddenYear = document.getElementById(ids.year);
    const hiddenStart = document.getElementById(ids.start);
    const hiddenUnits = ids.units ? document.getElementById(ids.units) : null;

    schoolInput.value = hiddenSchool ? hiddenSchool.value || '' : '';
    if (degreeInput) {
        degreeInput.value = hiddenDegree ? hiddenDegree.value || '' : '';
    }
    yearInput.value = hiddenYear ? hiddenYear.value || '' : '';
    yearStartInput.value = hiddenStart ? hiddenStart.value || '' : '';
    if (unitsInput) {
        unitsInput.value = hiddenUnits ? hiddenUnits.value || '' : '';
    }
}

function saveEducationToHidden() {
    const levelSelect = document.getElementById('edu_level');
    const schoolInput = document.getElementById('edu_school_name');
    const degreeInput = document.getElementById('edu_degree');
    const yearInput = document.getElementById('edu_year_graduated');
    const yearStartInput = document.getElementById('edu_year_started');
    const unitsInput = document.getElementById('edu_units');
    if (!levelSelect || !schoolInput || !yearInput || !yearStartInput) return;

    const level = levelSelect.value || 'elementary';
    const mapping = {
        elementary: { school: 'elementary_school', year: 'elementary_year', start: 'elementary_year_start' },
        highschool: { school: 'highschool_school', year: 'highschool_year', start: 'highschool_year_start' },
        seniorhigh: { school: 'seniorhigh_school', year: 'seniorhigh_year', start: 'seniorhigh_year_start' },
        college: { school: 'college_institution', degree: 'college_school', year: 'college_year', start: 'college_year_start', units: 'college_units' },
        masteral: { school: 'masteral_institution', degree: 'masteral_school', year: 'masteral_year', start: 'masteral_year_start', units: 'masteral_units' },
        doctoral: { school: 'doctoral_institution', degree: 'doctoral_school', year: 'doctoral_year', start: 'doctoral_year_start', units: 'doctoral_units' },
    };

    const ids = mapping[level];
    if (!ids) return;

    const hiddenSchool = document.getElementById(ids.school);
    const hiddenDegree = ids.degree ? document.getElementById(ids.degree) : null;
    const hiddenYear = document.getElementById(ids.year);
    const hiddenStart = document.getElementById(ids.start);
    const hiddenUnits = ids.units ? document.getElementById(ids.units) : null;

    if (hiddenSchool) hiddenSchool.value = schoolInput.value;
    if (hiddenDegree && degreeInput) hiddenDegree.value = degreeInput.value;
    if (hiddenYear) hiddenYear.value = yearInput.value;
    if (hiddenStart) hiddenStart.value = yearStartInput.value;
    if (hiddenUnits && unitsInput) hiddenUnits.value = unitsInput.value;

    // Update visible summary immediately
    updateEducationSummary(level, schoolInput.value, yearStartInput.value, yearInput.value);

    closeEducationModal();
}

// Reflect changes in the Educational Background summary without reloading
function updateEducationSummary(levelKey, school, startYear, endYear) {
    const row = document.getElementById('edu-summary-' + levelKey);
    const schoolEl = document.getElementById('edu-summary-' + levelKey + '-school');
    const yearsEl = document.getElementById('edu-summary-' + levelKey + '-years');
    const emptyEl = document.getElementById('edu-summary-empty');

    if (!row || !schoolEl || !yearsEl) return;

    const hasAnyValue = (school && school.trim() !== '') || (startYear && startYear.trim() !== '') || (endYear && endYear.trim() !== '');

    if (hasAnyValue) {
        row.classList.remove('hidden');
        schoolEl.textContent = school && school.trim() !== '' ? school : 'No details provided';

        let yearsText = '';
        if (startYear && startYear.trim() !== '') {
            yearsText += 'From ' + startYear.trim();
        }
        if (endYear && endYear.trim() !== '') {
            yearsText += (yearsText ? ' – ' : '') + 'To ' + endYear.trim();
        }
        yearsEl.textContent = yearsText;
    } else {
        // If nothing is set, hide the row again
        row.classList.add('hidden');
        schoolEl.textContent = 'No details provided';
        yearsEl.textContent = '';
    }

    // Toggle the "no records" text
    if (emptyEl) {
        const anyVisible = Array.from(document.querySelectorAll('[id^="edu-summary-"][id$="-school"]'))
            .some(el => !el.closest('.hidden'));
        emptyEl.style.display = anyVisible ? 'none' : '';
    }
}

// Clear one education level (used by Delete buttons)
function clearEducationLevel(levelKey) {
    const mapping = {
        elementary: { school: 'elementary_school', year: 'elementary_year', start: 'elementary_year_start' },
        highschool: { school: 'highschool_school', year: 'highschool_year', start: 'highschool_year_start' },
        seniorhigh: { school: 'seniorhigh_school', year: 'seniorhigh_year', start: 'seniorhigh_year_start' },
        college: { school: 'college_school', year: 'college_year', start: 'college_year_start', units: 'college_units' },
        masteral: { school: 'masteral_school', year: 'masteral_year', start: 'masteral_year_start', units: 'masteral_units' },
        doctoral: { school: 'doctoral_school', year: 'doctoral_year', start: 'doctoral_year_start', units: 'doctoral_units' },
    };

    const ids = mapping[levelKey];
    if (!ids) return;

    const hiddenSchool = document.getElementById(ids.school);
    const hiddenYear = document.getElementById(ids.year);
    const hiddenStart = document.getElementById(ids.start);
    const hiddenUnits = ids.units ? document.getElementById(ids.units) : null;

    if (hiddenSchool) hiddenSchool.value = '';
    if (hiddenYear) hiddenYear.value = '';
    if (hiddenStart) hiddenStart.value = '';
    if (hiddenUnits) hiddenUnits.value = '';

    // Update summary (will hide row if everything empty)
    updateEducationSummary(levelKey, '', '', '');
}
</script>
@endsection
