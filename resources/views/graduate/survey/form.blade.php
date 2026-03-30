@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Graduate Tracer Survey (GTS)</h1>
        <p class="text-gray-600">Complete the comprehensive survey to help us track graduate outcomes and improve our programs.</p>
    </div>

    <!-- Survey Form Card -->
    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ isset($survey) && $survey ? 'Edit Survey' : 'Survey Form' }}</h2>
                <p class="text-sm text-gray-600 mt-1">Multi‑step form based on the Graduate Tracer Survey (GTS). Use Next/Back to navigate. Required items have an asterisk (*).</p>
            </div>
            @if(isset($survey) && $survey)
                <a href="{{ route('graduate.survey.index') }}" class="text-sm text-blue-600 hover:text-blue-800"><i class="fas fa-arrow-left mr-1"></i>Back to Survey</a>
            @endif
        </div>
        
        <div class="p-6">
            @php
                $isEdit = isset($survey) && $survey;
                $formAction = $isEdit ? route('graduate.survey.update', $survey->id) : route('graduate.survey.store');
            @endphp
            <form method="POST" action="{{ $formAction }}" id="gts-form">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <!-- Step Indicators -->
                <div class="flex items-center gap-2 mb-6">
                    <div class="px-3 py-1 rounded bg-blue-600 text-white text-sm cursor-pointer hover:bg-blue-700 transition-colors" data-step-pill="1" onclick="goToStep(0)">A. General Info</div>
                    <div class="px-3 py-1 rounded bg-gray-200 text-gray-700 text-sm cursor-pointer hover:bg-gray-300 transition-colors" data-step-pill="2" onclick="goToStep(1)">B. Education</div>
                    <div class="px-3 py-1 rounded bg-gray-200 text-gray-700 text-sm cursor-pointer hover:bg-gray-300 transition-colors" data-step-pill="3" onclick="goToStep(2)">C. Training</div>
                    <div class="px-3 py-1 rounded bg-gray-200 text-gray-700 text-sm cursor-pointer hover:bg-gray-300 transition-colors" data-step-pill="4" onclick="goToStep(3)">D. Employment</div>
                    <div class="px-3 py-1 rounded bg-gray-200 text-gray-700 text-sm cursor-pointer hover:bg-gray-300 transition-colors" data-step-pill="5" onclick="goToStep(4)">E. Others</div>
                </div>

                <!-- STEP 1: A. GENERAL INFORMATION -->
                @php
                    $prefill = $prefill ?? [];
                    if (isset($survey) && $survey && is_array($survey->responses ?? null)) {
                        $prefill = array_merge($prefill, $survey->responses);
                    }
                @endphp
                <div class="step" data-step="1">
                    <h2 class="text-xl font-semibold mb-4">A. GENERAL INFORMATION</h2>
                    <p class="text-sm text-gray-600 mb-4"><i class="fas fa-info-circle mr-1"></i> Fields from your Complete Profile are pre-filled and cannot be edited here. Update them in your Complete Profile if needed.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">1. Name *</label>
                            @php
                                $nameValue = old('responses.name', $prefill['name'] ?? '');
                                $nameFromProfile = !empty($prefill['name']);
                            @endphp
                            <input type="text" name="responses[name]" class="w-full border rounded px-3 py-2 {{ $nameFromProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}" required
                                   value="{{ $nameValue }}" placeholder="From profile" {{ $nameFromProfile ? 'readonly' : '' }}>
                            @if($nameFromProfile)
                                <p class="text-xs text-gray-500 mt-1"><i class="fas fa-lock mr-1"></i>From Complete Profile</p>
                            @endif
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">2. Permanent Address</label>
                            @php
                                $addressValue = old('responses.permanent_address', $prefill['permanent_address'] ?? '');
                                $addressFromProfile = !empty($prefill['permanent_address']);
                            @endphp
                            <input type="text" name="responses[permanent_address]" class="w-full border rounded px-3 py-2 {{ $addressFromProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                   value="{{ $addressValue }}" {{ $addressFromProfile ? 'readonly' : '' }}>
                            @if($addressFromProfile)
                                <p class="text-xs text-gray-500 mt-1"><i class="fas fa-lock mr-1"></i>From Complete Profile</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">3. E-mail Address</label>
                            @php
                                $emailValue = old('responses.email', $prefill['email'] ?? '');
                                $emailFromProfile = !empty($prefill['email']);
                            @endphp
                            <input type="email" name="responses[email]" class="w-full border rounded px-3 py-2 {{ $emailFromProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                   value="{{ $emailValue }}" {{ $emailFromProfile ? 'readonly' : '' }}>
                            @if($emailFromProfile)
                                <p class="text-xs text-gray-500 mt-1"><i class="fas fa-lock mr-1"></i>From Complete Profile</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">4. Telephone or Contact Number(s)</label>
                            <input type="text" name="responses[telephone]" class="w-full border rounded px-3 py-2"
                                   value="{{ old('responses.telephone', $prefill['telephone'] ?? '') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">5. Mobile Number</label>
                            <input type="text" name="responses[mobile]" class="w-full border rounded px-3 py-2"
                                   value="{{ old('responses.mobile', $prefill['mobile'] ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">6. Civil Status</label>
                        @php 
                            $civilVal = old('responses.civil_status', $prefill['civil_status'] ?? '');
                            $civilFromProfile = !empty($prefill['civil_status']);
                        @endphp
                        @if($civilFromProfile)
                            <input type="hidden" name="responses[civil_status]" value="{{ $civilVal }}">
                        @endif
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 {{ $civilFromProfile ? 'opacity-60 pointer-events-none' : '' }}">
                            <label class="flex items-center"><input type="radio" name="responses[civil_status]" value="Single" class="mr-2" {{ $civilVal === 'Single' ? 'checked' : '' }} {{ $civilFromProfile ? 'disabled' : '' }}> Single</label>
                            <label class="flex items-center"><input type="radio" name="responses[civil_status]" value="Married" class="mr-2" {{ $civilVal === 'Married' ? 'checked' : '' }} {{ $civilFromProfile ? 'disabled' : '' }}> Married</label>
                            <label class="flex items-center"><input type="radio" name="responses[civil_status]" value="Separated" class="mr-2" {{ $civilVal === 'Separated' ? 'checked' : '' }} {{ $civilFromProfile ? 'disabled' : '' }}> Separated</label>
                            <label class="flex items-center"><input type="radio" name="responses[civil_status]" value="Single Parent" class="mr-2" {{ $civilVal === 'Single Parent' ? 'checked' : '' }} {{ $civilFromProfile ? 'disabled' : '' }}> Single Parent</label>
                            <label class="flex items-center"><input type="radio" name="responses[civil_status]" value="Widow or Widower" class="mr-2" {{ $civilVal === 'Widow or Widower' ? 'checked' : '' }} {{ $civilFromProfile ? 'disabled' : '' }}> Widow or Widower</label>
                        </div>
                        @if($civilFromProfile)
                            <p class="text-xs text-gray-500 mt-1"><i class="fas fa-lock mr-1"></i>From Complete Profile</p>
                        @endif
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">7. Sex</label>
                        @php 
                            $sexVal = old('responses.sex', $prefill['sex'] ?? '');
                            $sexFromProfile = !empty($prefill['sex']);
                        @endphp
                        @if($sexFromProfile)
                            <input type="hidden" name="responses[sex]" value="{{ $sexVal }}">
                        @endif
                        <div class="flex gap-4 {{ $sexFromProfile ? 'opacity-60 pointer-events-none' : '' }}">
                            <label class="flex items-center"><input type="radio" name="responses[sex]" value="Male" class="mr-2" {{ $sexVal === 'Male' ? 'checked' : '' }} {{ $sexFromProfile ? 'disabled' : '' }}> Male</label>
                            <label class="flex items-center"><input type="radio" name="responses[sex]" value="Female" class="mr-2" {{ $sexVal === 'Female' ? 'checked' : '' }} {{ $sexFromProfile ? 'disabled' : '' }}> Female</label>
                        </div>
                        @if($sexFromProfile)
                            <p class="text-xs text-gray-500 mt-1"><i class="fas fa-lock mr-1"></i>From Complete Profile</p>
                        @endif
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">8. Birthday</label>
                        @php 
                            $birthdayMonth = old('responses.birthday_month', $prefill['birthday_month'] ?? '');
                            $birthdayDay = old('responses.birthday_day', $prefill['birthday_day'] ?? '');
                            $birthdayYear = old('responses.birthday_year', $prefill['birthday_year'] ?? '');
                            $birthdayFromProfile = !empty($prefill['birthday_month']) || !empty($prefill['birthday_day']) || !empty($prefill['birthday_year']);
                        @endphp
                        <div class="flex gap-2">
                            <input type="text" name="responses[birthday_month]" placeholder="Month" class="w-20 border rounded px-3 py-2 {{ $birthdayFromProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                   value="{{ $birthdayMonth }}" {{ $birthdayFromProfile ? 'readonly' : '' }}>
                            <input type="text" name="responses[birthday_day]" placeholder="Day" class="w-20 border rounded px-3 py-2 {{ $birthdayFromProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                   value="{{ $birthdayDay }}" {{ $birthdayFromProfile ? 'readonly' : '' }}>
                            <input type="text" name="responses[birthday_year]" placeholder="Year" class="w-20 border rounded px-3 py-2 {{ $birthdayFromProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                   value="{{ $birthdayYear }}" {{ $birthdayFromProfile ? 'readonly' : '' }}>
                        </div>
                        @if($birthdayFromProfile)
                            <p class="text-xs text-gray-500 mt-1"><i class="fas fa-lock mr-1"></i>From Complete Profile</p>
                        @endif
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">9. Region of Origin</label>
                        <div class="grid grid-cols-3 md:grid-cols-4 gap-2 text-sm">
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 1" class="mr-2"> Region 1</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 2" class="mr-2"> Region 2</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 3" class="mr-2"> Region 3</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 4" class="mr-2"> Region 4</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 5" class="mr-2"> Region 5</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 6" class="mr-2"> Region 6</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 7" class="mr-2"> Region 7</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 8" class="mr-2"> Region 8</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 9" class="mr-2"> Region 9</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 10" class="mr-2"> Region 10</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 11" class="mr-2"> Region 11</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="Region 12" class="mr-2"> Region 12</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="NCR" class="mr-2"> NCR</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="CAR" class="mr-2"> CAR</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="ARMM" class="mr-2"> ARMM</label>
                            <label class="flex items-center"><input type="radio" name="responses[region]" value="CARAGA" class="mr-2"> CARAGA</label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">10. Province</label>
                            @php
                                $provinceValue = old('responses.province', $prefill['province'] ?? '');
                                $provinceFromProfile = !empty($prefill['province']);
                            @endphp
                            <input type="text" name="responses[province]" class="w-full border rounded px-3 py-2 {{ $provinceFromProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                   value="{{ $provinceValue }}" {{ $provinceFromProfile ? 'readonly' : '' }}>
                            @if($provinceFromProfile)
                                <p class="text-xs text-gray-500 mt-1"><i class="fas fa-lock mr-1"></i>From Complete Profile</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">11. Location of Residence</label>
                            <div class="flex gap-4">
                                <label class="flex items-center"><input type="radio" name="responses[residence_location]" value="City" class="mr-2"> City</label>
                                <label class="flex items-center"><input type="radio" name="responses[residence_location]" value="Municipality" class="mr-2"> Municipality</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: B. EDUCATIONAL BACKGROUND -->
                <div class="step hidden" data-step="2">
                    <h2 class="text-xl font-semibold mb-4">B. EDUCATIONAL BACKGROUND</h2>
                    <p class="text-sm text-gray-600 mb-4"><i class="fas fa-info-circle mr-1"></i> Educational background from your Complete Profile is pre-filled. You can edit any field.</p>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">12. Educational Attainment</label>
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="border border-gray-300 px-3 py-2 text-left">School / College / University</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left">Degree / Course</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left">Year Started</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left">Year Graduated</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left">Honor(s) or Award(s) Received</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Elementary School -->
                                    <tr>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[elementary_school]" class="w-full border-0 focus:ring-0" placeholder="Enter school name" value="{{ old('responses.elementary_school', $prefill['elementary_school'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[elementary_degree]" class="w-full border-0 focus:ring-0" placeholder="N/A or grade level" value="{{ old('responses.elementary_degree', $prefill['elementary_degree'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[elementary_year_start]" class="w-full border-0 focus:ring-0" placeholder="Enter year started" value="{{ old('responses.elementary_year_start', $prefill['elementary_year_start'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[elementary_year]" class="w-full border-0 focus:ring-0" placeholder="Enter year graduated" value="{{ old('responses.elementary_year', $prefill['elementary_year'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[elementary_honors]" class="w-full border-0 focus:ring-0" placeholder="Enter honors/awards" value="{{ old('responses.elementary_honors', $prefill['elementary_honors'] ?? '') }}">
                                        </td>
                                    </tr>
                                    <!-- High School -->
                                    <tr>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[highschool_school]" class="w-full border-0 focus:ring-0" placeholder="Enter school name" value="{{ old('responses.highschool_school', $prefill['highschool_school'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[highschool_degree]" class="w-full border-0 focus:ring-0" placeholder="N/A or strand" value="{{ old('responses.highschool_degree', $prefill['highschool_degree'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[highschool_year_start]" class="w-full border-0 focus:ring-0" placeholder="Enter year started" value="{{ old('responses.highschool_year_start', $prefill['highschool_year_start'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[highschool_year]" class="w-full border-0 focus:ring-0" placeholder="Enter year graduated" value="{{ old('responses.highschool_year', $prefill['highschool_year'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[highschool_honors]" class="w-full border-0 focus:ring-0" placeholder="Enter honors/awards" value="{{ old('responses.highschool_honors', $prefill['highschool_honors'] ?? '') }}">
                                        </td>
                                    </tr>
                                    <!-- Senior High School -->
                                    <tr>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[seniorhigh_school]" class="w-full border-0 focus:ring-0" placeholder="Enter school name" value="{{ old('responses.seniorhigh_school', $prefill['seniorhigh_school'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[seniorhigh_degree]" class="w-full border-0 focus:ring-0" placeholder="Strand or specialization" value="{{ old('responses.seniorhigh_degree', $prefill['seniorhigh_degree'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[seniorhigh_year_start]" class="w-full border-0 focus:ring-0" placeholder="Enter year started" value="{{ old('responses.seniorhigh_year_start', $prefill['seniorhigh_year_start'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[seniorhigh_year]" class="w-full border-0 focus:ring-0" placeholder="Enter year graduated" value="{{ old('responses.seniorhigh_year', $prefill['seniorhigh_year'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[seniorhigh_honors]" class="w-full border-0 focus:ring-0" placeholder="Enter honors/awards" value="{{ old('responses.seniorhigh_honors', $prefill['seniorhigh_honors'] ?? '') }}">
                                        </td>
                                    </tr>
                                    <!-- College Degree -->
                                    <tr>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[college_1]" class="w-full border-0 focus:ring-0" placeholder="Enter college/university" value="{{ old('responses.college_1', $prefill['college_1'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[degree_1]" class="w-full border-0 focus:ring-0" placeholder="Enter degree/program" value="{{ old('responses.degree_1', $prefill['degree_1'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[year_started_1]" class="w-full border-0 focus:ring-0" placeholder="Enter year started" value="{{ old('responses.year_started_1', $prefill['year_started_1'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[year_graduated_1]" class="w-full border-0 focus:ring-0" placeholder="Enter year graduated" value="{{ old('responses.year_graduated_1', $prefill['year_graduated_1'] ?? '') }}">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[honors_1]" class="w-full border-0 focus:ring-0" placeholder="Enter honors/awards" value="{{ old('responses.honors_1', $prefill['honors_1'] ?? '') }}">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: C. TRAINING(S)/ADVANCE STUDIES -->
                <div class="step hidden" data-step="3">
                    <h2 class="text-xl font-semibold mb-4">C. TRAINING(S)/ADVANCE STUDIES ATTENDED AFTER COLLEGE</h2>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">15a. Please list down all professional or work-related training program(s) including advance studies you have attended after college.</label>
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="border border-gray-300 px-3 py-2 text-left">Title of Training or Advance Study</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left">Duration and Credits Earned</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left">Name of Training Institution/College/University</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[training_title_1]" class="w-full border-0 focus:ring-0" placeholder="Enter training title">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[training_duration_1]" class="w-full border-0 focus:ring-0" placeholder="Enter duration & credits">
                                        </td>
                                        <td class="border border-gray-300 px-3 py-2">
                                            <input type="text" name="responses[training_institution_1]" class="w-full border-0 focus:ring-0" placeholder="Enter institution name">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: D. EMPLOYMENT DATA -->
                <div class="step hidden" data-step="4">
                    <h2 class="text-xl font-semibold mb-4">D. EMPLOYMENT DATA</h2>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">16. Are you presently employed?</label>
                        @php $empVal = old('responses.presently_employed', $prefill['presently_employed'] ?? ''); @endphp
                        <div class="space-y-2">
                            <label class="flex items-center"><input type="radio" name="responses[presently_employed]" value="Yes" class="mr-2" {{ $empVal === 'Yes' ? 'checked' : '' }}> Yes</label>
                            <label class="flex items-center"><input type="radio" name="responses[presently_employed]" value="No" class="mr-2" {{ $empVal === 'No' ? 'checked' : '' }}> No</label>
                            <label class="flex items-center"><input type="radio" name="responses[presently_employed]" value="Never Employed" class="mr-2" {{ $empVal === 'Never Employed' ? 'checked' : '' }}> Never Employed</label>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">19. Present occupation (Ex. Grade School Teacher, Electrical Engineer, Self-employed)</label>
                        <input type="text" name="responses[present_occupation]" class="w-full border rounded px-3 py-2" placeholder="Enter your present occupation"
                               value="{{ old('responses.present_occupation', $prefill['present_occupation'] ?? '') }}">
                    </div>
                </div>

                <!-- STEP 5: E. OTHERS / FINAL -->
                <div class="step hidden" data-step="5">
                    <h2 class="text-xl font-semibold mb-4">E. ADDITIONAL INFORMATION</h2>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">32. Was the curriculum you had in college relevant to your first job?</label>
                        <div class="flex gap-4">
                            <label class="flex items-center"><input type="radio" name="responses[curriculum_relevant]" value="Yes" class="mr-2"> Yes</label>
                            <label class="flex items-center"><input type="radio" name="responses[curriculum_relevant]" value="No" class="mr-2"> No</label>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">34. List down suggestions to further improve your course curriculum</label>
                        <textarea name="responses[curriculum_suggestions]" class="w-full border rounded px-3 py-2" rows="4" placeholder="Enter your suggestions for curriculum improvement"></textarea>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="mt-8 flex items-center justify-between">
                    <button type="button" class="px-4 py-2 rounded bg-gray-200 text-gray-800" id="btn-prev">Back</button>
                    <div class="space-x-2">
                        <button type="button" class="px-4 py-2 rounded bg-blue-100 text-blue-700" id="btn-next">Next</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 hidden cursor-pointer relative z-10" id="btn-submit" style="pointer-events: auto !important;">{{ isset($survey) && $survey ? 'Update Survey' : 'Submit Survey' }}</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  console.log('Survey form JavaScript loaded');
  
  const steps = Array.from(document.querySelectorAll('.step'));
  let current = 0;
  const prev = document.getElementById('btn-prev');
  const next = document.getElementById('btn-next');
  const submit = document.getElementById('btn-submit');
  const pills = Array.from(document.querySelectorAll('[data-step-pill]'));
  const form = document.getElementById('gts-form');

  console.log('Found elements:', { steps: steps.length, prev, next, submit, pills: pills.length });
  
  // Function to navigate directly to a specific step
  window.goToStep = function(stepIndex) {
    if (stepIndex >= 0 && stepIndex < steps.length) {
      current = stepIndex;
      render();
    }
  };
  
  // Make step pills clickable
  pills.forEach((pill, index) => {
    pill.addEventListener('click', function() {
      goToStep(index);
    });
  });
  
  // Debug submit button specifically
  if (submit) {
    console.log('Submit button found:', submit);
    console.log('Submit button classes:', submit.className);
    console.log('Submit button disabled:', submit.disabled);
  } else {
    console.error('Submit button NOT found!');
  }

  function render() {
    console.log('Rendering step:', current);
    steps.forEach((el, i) => el.classList.toggle('hidden', i !== current));
    // Manage required attributes so hidden steps don't block submit
    steps.forEach((el, i) => {
      const inputs = el.querySelectorAll('input, select, textarea');
      inputs.forEach((inp) => {
        const wasRequired = inp.getAttribute('data-was-required') === 'true';
        if (i === current) {
          // Restore required only if originally required
          if (wasRequired) inp.setAttribute('required', 'required');
        } else {
          // Remember if this field was required, then remove required to avoid HTML5 blocking
          if (inp.hasAttribute('required')) inp.setAttribute('data-was-required', 'true');
          if (!inp.hasAttribute('data-was-required')) inp.setAttribute('data-was-required', inp.hasAttribute('required') ? 'true' : 'false');
          inp.removeAttribute('required');
        }
      });
    });
    pills.forEach((el, i) => {
      el.classList.toggle('bg-blue-600', i === current);
      el.classList.toggle('text-white', i === current);
      el.classList.toggle('bg-gray-200', i !== current);
      el.classList.toggle('text-gray-700', i !== current);
    });
    if (prev) {
      prev.classList.remove('hidden');
      prev.disabled = current === 0;
      prev.classList.toggle('opacity-50', current === 0);
      prev.classList.toggle('cursor-not-allowed', current === 0);
    }
    if (next) next.classList.toggle('hidden', current === steps.length - 1);
    if (submit) submit.classList.toggle('hidden', current !== steps.length - 1);
  }

  if (prev) {
    prev.addEventListener('click', function(e) {
      e.preventDefault();
      console.log('Previous clicked, current:', current);
      if (current > 0) { 
        current--; 
        render(); 
      }
    });
  }

  if (next) {
    next.addEventListener('click', function(e) {
      e.preventDefault();
      console.log('Next clicked, current:', current);
      // Validate visible step before moving forward
      const currentStep = steps[current];
      const requiredInputs = currentStep.querySelectorAll('[required]');
      for (const inp of requiredInputs) {
        if (!inp.checkValidity()) {
          inp.reportValidity();
          return;
        }
      }
      if (current < steps.length - 1) {
        current++;
        render();
      }
    });
  }

  if (form) {
    form.addEventListener('submit', function(e) {
      // Re-enable required checks only for data that must be present, but avoid blocking due to hidden steps
      // Perform a final soft validation across all steps (optional)
      // Ensure all inputs are included in POST: do NOT disable fields; we only manipulated 'required'
      console.log('Submitting survey');
    });

    if (submit) {
      submit.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Submit button clicked - CLICK EVENT');
        
        // Validate all visible required fields
        const allInputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;
        
        allInputs.forEach(input => {
          if (!input.value.trim()) {
            isValid = false;
            input.reportValidity();
          }
        });
        
        if (isValid) {
          console.log('Form is valid, submitting...');
          // Don't remove required attributes, just submit normally
          form.submit();
        } else {
          console.log('Form validation failed');
        }
      });
    }
  }

  render();
});
</script>
@endpush
