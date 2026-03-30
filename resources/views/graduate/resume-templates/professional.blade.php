<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $graduate->first_name ?? 'Graduate' }} {{ $graduate->last_name ?? 'Resume' }} - Professional Resume</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Source+Sans+Pro:wght@300;400;600;700&display=swap');
        
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .resume-container {
            font-family: 'Source Sans Pro', sans-serif;
        }
        
        .name-title {
            font-family: 'Playfair Display', serif;
        }
        
        .sidebar {
            background: linear-gradient(180deg, #1e3a5f 0%, #0f2744 100%);
        }
        
        .profile-picture {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border: 4px solid rgba(255,255,255,0.3);
            border-radius: 50%;
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            font-size: 18px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid #1e3a5f;
        }
        
        .sidebar-section-title {
            font-size: 14px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            color: #93c5fd;
        }
        
        .skill-bar {
            height: 6px;
            background: rgba(255,255,255,0.2);
            border-radius: 3px;
            overflow: hidden;
        }
        
        .skill-progress {
            height: 100%;
            background: linear-gradient(90deg, #60a5fa, #93c5fd);
            border-radius: 3px;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 24px;
            margin-bottom: 24px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 8px;
            width: 10px;
            height: 10px;
            background: #1e3a5f;
            border-radius: 50%;
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            left: 4px;
            top: 22px;
            width: 2px;
            height: calc(100% + 4px);
            background: #e5e7eb;
        }
        
        .timeline-item:last-child::after {
            display: none;
        }
        
        .certificate-thumb {
            width: 72px; height: 90px; object-fit: cover; border-radius: 4px; cursor: pointer;
            border: 1px solid rgba(255,255,255,0.2); transition: box-shadow 0.2s;
        }
        .certificate-thumb:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
        .cert-viewer-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 9999;
            display: flex; align-items: center; justify-content: center; padding: 1rem;
        }
        .cert-viewer-content { max-width: 95vw; max-height: 95vh; position: relative; }
        .cert-viewer-content img { max-width: 100%; max-height: 90vh; object-fit: contain; display: block; }
        .cert-viewer-content iframe { width: 90vw; height: 90vh; border: none; border-radius: 4px; }
        .cert-viewer-close {
            position: absolute; top: -44px; right: 0; background: #fff; color: #333;
            width: 36px; height: 36px; border-radius: 50%; border: none; cursor: pointer;
            font-size: 1.25rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        @page {
            size: A4;
            margin: 0.25in;
        }
        @media print {
            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            body { 
                margin: 0;
                padding: 0;
                background: white;
            }
            .no-print { display: none !important; }
            .resume-container {
                max-width: 100% !important;
                margin: 0 !important;
                box-shadow: none !important;
            }
            .sidebar {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .mb-8, .mb-10 {
                margin-bottom: 6px !important;
            }
            .p-8, .p-10 {
                padding: 6px !important;
            }
            .space-y-3 > * + *, .space-y-4 > * + * {
                margin-top: 3px !important;
            }
        }
        
        .editable-field {
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .editable-field:hover {
            background-color: rgba(255,255,255,0.1);
            border-radius: 4px;
        }
        
        .editable-field.editing {
            background-color: rgba(255,255,255,0.2);
            border: 2px solid #60a5fa;
            border-radius: 4px;
            padding: 4px;
        }
        
        .edit-input {
            width: 100%;
            border: none;
            background: transparent;
            font-family: inherit;
            font-size: inherit;
            color: #111827;
            outline: none;
            resize: none;
        }
        .edit-input:focus {
            color: #111827;
        }
        
        .edit-hint {
            position: absolute;
            top: -25px;
            left: 0;
            background: #1e3a5f;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
            z-index: 10;
        }
        
        .editable-field:hover .edit-hint {
            opacity: 1;
        }
    </style>
</head>
<body>
    <!-- Action Buttons -->
    <div class="no-print fixed top-4 right-4 z-50 flex gap-2">
        <button onclick="openCertificateModal()" class="bg-yellow-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-yellow-700 transition-colors">
            <i class="fas fa-certificate mr-2"></i>Add Certificate
        </button>
        <button id="editBtn" onclick="toggleEditMode()" class="bg-purple-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-purple-700 transition-colors">
            <i class="fas fa-edit mr-2"></i>Edit Resume
        </button>
        <button id="saveBtn" onclick="saveResume()" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-green-700 transition-colors hidden">
            <i class="fas fa-save mr-2"></i>Save Changes
        </button>
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-blue-700 transition-colors">
            <i class="fas fa-print mr-2"></i>Print
        </button>
        <button onclick="downloadPDF()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-indigo-700 transition-colors">
            <i class="fas fa-download mr-2"></i>Download PDF
        </button>
        <button onclick="window.close()" class="bg-gray-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-times mr-2"></i>Close
        </button>
    </div>

    <!-- Certificate Upload Modal -->
    <div id="certificateModal" class="no-print fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Upload Certificate</h3>
                <button onclick="closeCertificateModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="certificateUploadForm" class="space-y-4">
                @csrf
                <div>
                    <label for="cert_title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                    <input type="text" id="cert_title" name="title" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., AWS Certified Solutions Architect">
                </div>
                <div>
                    <label for="cert_file" class="block text-sm font-medium text-gray-700 mb-2">Certificate File</label>
                    <input type="file" id="cert_file" name="certificate_file" required accept="image/*,.pdf,.doc,.docx"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">JPG, PNG, PDF, DOC, DOCX. Max size 5MB.</p>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeCertificateModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                        <i class="fas fa-upload mr-2"></i>Upload
                    </button>
                </div>
            </form>
        </div>
    </div>

    @php
        $resumeContent = json_decode($resume->content ?? '{}', true);
        
        $stringFields = ['address', 'contact_number', 'email', 'first_name', 'last_name', 'birth_date', 'place_of_birth', 'civil_status', 'citizenship', 'religion', 'height', 'weight', 'father_name', 'mother_name', 'sss_number', 'tin_number', 'program', 'student_id', 'batch_year', 'graduation_date', 'current_company', 'current_position', 'employment_start_date', 'skills', 'objective'];
        foreach ($stringFields as $field) {
            if (isset($resumeContent[$field]) && !is_string($resumeContent[$field])) {
                $resumeContent[$field] = is_array($resumeContent[$field]) ? implode("\n", $resumeContent[$field]) : (string) $resumeContent[$field];
            }
        }
    @endphp

    <div class="resume-container max-w-5xl mx-auto my-8 bg-white shadow-2xl flex" style="min-height: 1100px;">
        <!-- Sidebar -->
        <div class="sidebar w-72 text-white p-8 flex-shrink-0">
            <!-- Profile Picture -->
            <div class="text-center mb-8">
                <div class="relative inline-block">
                    <img src="{{ $graduate->profile_picture ? route('graduate.profile.picture.display') : asset('images/default-avatar.svg') }}" 
                         alt="Profile Picture" 
                         class="profile-picture mx-auto"
                         id="profile-image">
                    
                    <button onclick="document.getElementById('profile-upload').click()" 
                            class="absolute bottom-2 right-2 bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-xs hover:bg-blue-600 transition-colors no-print">
                        <i class="fas fa-camera"></i>
                    </button>
                    
                    <input type="file" id="profile-upload" accept="image/*" class="hidden" onchange="uploadProfilePicture(this)">
                </div>
            </div>

            <!-- Contact Info -->
            <div class="mb-8">
                <h3 class="sidebar-section-title">Contact</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start">
                        <i class="fas fa-envelope w-5 mt-1 text-blue-300"></i>
                        <div class="editable-field ml-3 flex-1" data-field="email" data-type="text">
                            <span class="field-display">{{ $resumeContent['email'] ?? $graduate->user->email ?? 'email@example.com' }}</span>
                            <input type="text" class="edit-input hidden" value="{{ $resumeContent['email'] ?? $graduate->user->email ?? 'email@example.com' }}">
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-phone w-5 mt-1 text-blue-300"></i>
                        <div class="editable-field ml-3 flex-1" data-field="contact_number" data-type="text">
                            <span class="field-display">{{ $resumeContent['contact_number'] ?? $graduate->contact_number ?? '+63 912 345 6789' }}</span>
                            <input type="text" class="edit-input hidden" value="{{ $resumeContent['contact_number'] ?? $graduate->contact_number ?? '+63 912 345 6789' }}">
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt w-5 mt-1 text-blue-300"></i>
                        <div class="editable-field ml-3 flex-1" data-field="address" data-type="text">
                            <span class="field-display">{{ $resumeContent['address'] ?? $graduate->present_address ?? 'Address not provided' }}</span>
                            <input type="text" class="edit-input hidden" value="{{ $resumeContent['address'] ?? $graduate->present_address ?? 'Address not provided' }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills (from Complete Profile: skills with proficiency) -->
            <div class="mb-8">
                <h3 class="sidebar-section-title">Skills</h3>
                <div class="space-y-4">
                    @php
                        $sp = $graduate->skills_with_proficiency ?? [];
                        if (!empty($sp) && is_array($sp)) {
                            $skillsForResume = array_slice($sp, 0, 10);
                        } else {
                            $skills = $resumeContent['skills'] ?? $graduate->skills ?? 'Communication, Leadership, Problem Solving, Teamwork, Time Management';
                            $skillsList = is_string($skills) ? array_map('trim', explode(',', $skills)) : (is_array($skills) ? $skills : []);
                            $skillsForResume = array_slice($skillsList, 0, 6);
                            $skillsForResume = array_map(fn($s) => ['name' => is_string($s) ? $s : ($s['name'] ?? ''), 'percentage' => (int)($s['percentage'] ?? 80)], $skillsForResume);
                        }
                    @endphp
                    @foreach($skillsForResume as $item)
                    @php
                        $name = is_array($item) ? ($item['name'] ?? '') : (string)$item;
                        $pct = is_array($item) ? (int)($item['percentage'] ?? 80) : 80;
                    @endphp
                    @if($name !== '')
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span>{{ $name }}</span>
                            <span class="text-gray-400">{{ $pct }}%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: {{ max(0, min(100, $pct)) }}%"></div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>

            <!-- Languages (from Complete Profile) -->
            <div class="mb-8">
                <h3 class="sidebar-section-title">Languages</h3>
                <div class="space-y-3 text-sm">
                    @php
                        $langs = $graduate->languages_with_proficiency ?? [];
                        if (empty($langs)) {
                            $langs = [['name' => 'Filipino', 'proficiency' => 'Native'], ['name' => 'English', 'proficiency' => 'Fluent']];
                        }
                    @endphp
                    @foreach($langs as $l)
                    @if(!empty($l['name']))
                    <div class="flex justify-between">
                        <span>{{ $l['name'] }}</span>
                        <span class="text-blue-300">{{ $l['proficiency'] ?? 'Fluent' }}</span>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>

            <!-- Personal Info -->
            <div>
                <h3 class="sidebar-section-title">Personal Info</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-blue-200">Birthday</span>
                        <span>{{ $resumeContent['birth_date'] ?? ($graduate->birth_date ? \Carbon\Carbon::parse($graduate->birth_date)->format('M d, Y') : 'N/A') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-blue-200">Nationality</span>
                        <span>{{ $resumeContent['citizenship'] ?? $graduate->citizenship ?? 'Filipino' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-blue-200">Civil Status</span>
                        <span>{{ $resumeContent['civil_status'] ?? ucfirst($graduate->civil_status ?? 'Single') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-10">
            <!-- Header -->
            <div class="mb-10">
                <h1 class="name-title text-4xl font-bold text-gray-800 mb-2">
                    @php
                        $fullName = $resumeContent['full_name'] ?? ($graduate->first_name && $graduate->last_name ? trim($graduate->first_name . ' ' . $graduate->last_name) : ($graduate->first_name ?? $graduate->last_name ?? ($resumeContent['first_name'] ?? '') . ' ' . ($resumeContent['last_name'] ?? '')));
                        $fullName = trim($fullName) ?: 'Full Name';
                    @endphp
                    <span class="editable-field" data-field="full_name" data-type="text">
                        <span class="field-display">{{ $fullName }}</span>
                        <input type="text" class="edit-input hidden" value="{{ $fullName }}">
                    </span>
                </h1>
                <p class="text-xl text-gray-600 font-light tracking-wide">
                    <span class="editable-field" data-field="job_title" data-type="text">
                        <span class="field-display">{{ $resumeContent['job_title'] ?? $graduate->current_position ?? 'Professional' }}</span>
                        <input type="text" class="edit-input hidden" value="{{ $resumeContent['job_title'] ?? $graduate->current_position ?? 'Professional' }}">
                    </span>
                </p>
            </div>

            <!-- Professional Summary -->
            <div class="mb-10">
                <h2 class="section-title text-gray-800">Professional Summary</h2>
                <div class="editable-field" data-field="objective" data-type="textarea">
                    <p class="field-display text-gray-600 leading-relaxed">{{ $resumeContent['objective'] ?? 'A dedicated and results-driven professional with a strong educational background from the University of Science and Technology of Southern Philippines. Committed to delivering excellence and contributing to organizational success through innovative problem-solving and collaborative teamwork.' }}</p>
                    <textarea class="edit-input hidden" rows="4">{{ $resumeContent['objective'] ?? 'A dedicated and results-driven professional with a strong educational background from the University of Science and Technology of Southern Philippines. Committed to delivering excellence and contributing to organizational success through innovative problem-solving and collaborative teamwork.' }}</textarea>
                </div>
            </div>

            <!-- Work Experience -->
            <div class="mb-10">
                <h2 class="section-title text-gray-800">Work Experience</h2>
                
                @if($graduate->is_employed && $graduate->current_position)
                <div class="timeline-item">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">
                                <span class="editable-field" data-field="current_position" data-type="text">
                                    <span class="field-display">{{ $resumeContent['current_position'] ?? $graduate->current_position }}</span>
                                    <input type="text" class="edit-input hidden" value="{{ $resumeContent['current_position'] ?? $graduate->current_position }}">
                                </span>
                            </h3>
                            <p class="text-blue-600 font-medium">
                                <span class="editable-field" data-field="current_company" data-type="text">
                                    <span class="field-display">{{ $resumeContent['current_company'] ?? $graduate->current_company ?? 'Company Name' }}</span>
                                    <input type="text" class="edit-input hidden" value="{{ $resumeContent['current_company'] ?? $graduate->current_company ?? 'Company Name' }}">
                                </span>
                            </p>
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $graduate->employment_start_date ? \Carbon\Carbon::parse($graduate->employment_start_date)->format('M Y') : 'Present' }} - Present
                        </span>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Responsible for key initiatives and projects that drive organizational growth and efficiency. 
                        Collaborating with cross-functional teams to deliver high-quality results.
                    </p>
                </div>
                @endif

                <div class="timeline-item">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">Previous Position</h3>
                            <p class="text-blue-600 font-medium">Previous Company</p>
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">2020 - 2022</span>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Contributed to team success through dedicated work and professional growth. 
                        Developed key skills and competencies relevant to the industry.
                    </p>
                </div>
            </div>

            <!-- Education -->
            <div class="mb-10">
                <h2 class="section-title text-gray-800">Education</h2>

                @php
                    $hasCollege = $graduate->college_institution || $graduate->college_school;
                    $hasMasteral = $graduate->masteral_institution || $graduate->masteral_school;
                    $hasDoctoral = $graduate->doctoral_institution || $graduate->doctoral_school;
                    $hasSeniorHigh = $graduate->seniorhigh_school;
                    $hasHighSchool = $graduate->highschool_school;
                    $hasElementary = $graduate->elementary_school;
                @endphp
                
                <!-- College -->
                @if($hasCollege)
                <div class="timeline-item">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">
                                {{ $graduate->college_school ?? $graduate->program ?? 'Degree / Program' }}
                            </h3>
                            <p class="text-blue-600 font-medium">
                                {{ $graduate->college_institution ?? 'College / University' }}
                            </p>
                        </div>
                        @if($graduate->college_year_start || $graduate->college_year)
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $graduate->college_year_start ?? 'Year Started' }} - {{ $graduate->college_year ?? 'Year Graduated' }}
                        </span>
                        @endif
                    </div>
                    <p class="text-gray-600 text-sm">
                        @if($graduate->college_units)
                            Units Earned: {{ $graduate->college_units }}
                        @endif
                    </p>
                </div>
                @endif

                <!-- Masteral -->
                @if($hasMasteral)
                <div class="timeline-item">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">
                                {{ $graduate->masteral_school ?? 'Masteral Program' }}
                            </h3>
                            <p class="text-blue-600 font-medium">
                                {{ $graduate->masteral_institution ?? 'Graduate School' }}
                            </p>
                        </div>
                        @if($graduate->masteral_year_start || $graduate->masteral_year)
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $graduate->masteral_year_start ?? 'Year Started' }} - {{ $graduate->masteral_year ?? 'Year Graduated' }}
                        </span>
                        @endif
                    </div>
                    <p class="text-gray-600 text-sm">
                        @if($graduate->masteral_units)
                            Units Earned: {{ $graduate->masteral_units }}
                        @endif
                    </p>
                </div>
                @endif

                <!-- Doctoral -->
                @if($hasDoctoral)
                <div class="timeline-item">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">
                                {{ $graduate->doctoral_school ?? 'Doctoral Program' }}
                            </h3>
                            <p class="text-blue-600 font-medium">
                                {{ $graduate->doctoral_institution ?? 'Doctoral School' }}
                            </p>
                        </div>
                        @if($graduate->doctoral_year_start || $graduate->doctoral_year)
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $graduate->doctoral_year_start ?? 'Year Started' }} - {{ $graduate->doctoral_year ?? 'Year Graduated' }}
                        </span>
                        @endif
                    </div>
                    <p class="text-gray-600 text-sm">
                        @if($graduate->doctoral_units)
                            Units Earned: {{ $graduate->doctoral_units }}
                        @endif
                    </p>
                </div>
                @endif

                <!-- Senior High -->
                @if($hasSeniorHigh)
                <div class="timeline-item">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">Senior High School</h3>
                            <p class="text-blue-600 font-medium">
                                {{ $graduate->seniorhigh_school }}
                            </p>
                        </div>
                        @if($graduate->seniorhigh_year_start || $graduate->seniorhigh_year)
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $graduate->seniorhigh_year_start ?? 'Year Started' }} - {{ $graduate->seniorhigh_year ?? 'Year Graduated' }}
                        </span>
                        @endif
                    </div>
                </div>
                @endif

                <!-- High School -->
                @if($hasHighSchool)
                <div class="timeline-item">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">Secondary / High School</h3>
                            <p class="text-blue-600 font-medium">
                                {{ $graduate->highschool_school }}
                            </p>
                        </div>
                        @if($graduate->highschool_year_start || $graduate->highschool_year)
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $graduate->highschool_year_start ?? 'Year Started' }} - {{ $graduate->highschool_year ?? 'Year Graduated' }}
                        </span>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Elementary -->
                @if($hasElementary)
                <div class="timeline-item">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">Elementary</h3>
                            <p class="text-blue-600 font-medium">
                                {{ $graduate->elementary_school }}
                            </p>
                        </div>
                        @if($graduate->elementary_year_start || $graduate->elementary_year)
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $graduate->elementary_year_start ?? 'Year Started' }} - {{ $graduate->elementary_year ?? 'Year Graduated' }}
                        </span>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Certifications -->
            <div>
                <h2 class="section-title text-gray-800">Certifications & Achievements</h2>
                <div id="certificates-container" class="grid grid-cols-2 gap-4">
                    @if(isset($certificates) && $certificates->count() > 0)
                        @foreach($certificates as $certificate)
                        @php
                            $ext = strtolower(pathinfo($certificate->file_path, PATHINFO_EXTENSION));
                            $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            $certUrl = route('graduate.profile.certificates.file', $certificate->id);
                        @endphp
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 hover:shadow-md transition-shadow certificate-item flex gap-3" data-id="{{ $certificate->id }}">
                            @if($isImg)
                            <img src="{{ $certUrl }}" alt="{{ $certificate->title }}" class="certificate-thumb no-print flex-shrink-0"
                                 onclick="openCertificateViewer('{{ $certUrl }}', true)" title="Click to view full size">
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-800">{{ $certificate->title }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $certificate->created_at->format('M Y') }}</p>
                                        @if($isImg)
                                            <a href="#" onclick="openCertificateViewer('{{ $certUrl }}', true); return false;" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">
                                                <i class="fas fa-expand mr-1"></i>View full size
                                            </a>
                                        @elseif($ext === 'pdf')
                                            <a href="#" onclick="openCertificateViewer('{{ $certUrl }}', false); return false;" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">
                                                <i class="fas fa-expand mr-1"></i>View full size
                                            </a>
                                            <a href="{{ $certUrl }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block ml-2">
                                                <i class="fas fa-download mr-1"></i>Download (PDF)
                                            </a>
                                        @else
                                            <a href="{{ $certUrl }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">
                                                <i class="fas fa-download mr-1"></i>Download ({{ strtoupper($ext) }})
                                            </a>
                                        @endif
                                    </div>
                                    <button onclick="deleteCertificate({{ $certificate->id }})" class="no-print text-red-600 hover:text-red-800 ml-2" title="Delete">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-span-2 text-center py-8 text-gray-500">
                            <i class="fas fa-certificate text-4xl mb-2"></i>
                            <p>No certificates yet. Click "Add Certificate" to upload.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Certificate viewer lightbox -->
    <div id="certificateViewerModal" class="no-print cert-viewer-overlay hidden" onclick="if(event.target===this) closeCertificateViewer()">
        <div class="cert-viewer-content" onclick="event.stopPropagation()">
            <button type="button" class="cert-viewer-close" onclick="closeCertificateViewer()" aria-label="Close">&times;</button>
            <div id="certViewerImageWrap" class="hidden"><img id="certViewerImage" src="" alt="Certificate"></div>
            <div id="certViewerIframeWrap" class="hidden"><iframe id="certViewerIframe" src="" title="Certificate"></iframe></div>
        </div>
    </div>

    <script>
        let isEditMode = false;
        let originalValues = {};

        function openCertificateViewer(url, isImage) {
            var m = document.getElementById('certificateViewerModal');
            var imgWrap = document.getElementById('certViewerImageWrap');
            var iframeWrap = document.getElementById('certViewerIframeWrap');
            var img = document.getElementById('certViewerImage');
            var ifr = document.getElementById('certViewerIframe');
            imgWrap.classList.add('hidden');
            iframeWrap.classList.add('hidden');
            if (isImage) {
                img.src = url;
                imgWrap.classList.remove('hidden');
            } else {
                ifr.src = url;
                iframeWrap.classList.remove('hidden');
            }
            m.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeCertificateViewer() {
            document.getElementById('certificateViewerModal').classList.add('hidden');
            document.getElementById('certViewerImage').src = '';
            document.getElementById('certViewerIframe').src = '';
            document.body.style.overflow = '';
        }

        function toggleEditMode() {
            isEditMode = !isEditMode;
            const editBtn = document.getElementById('editBtn');
            const saveBtn = document.getElementById('saveBtn');
            const editableFields = document.querySelectorAll('.editable-field');

            if (isEditMode) {
                editBtn.innerHTML = '<i class="fas fa-times mr-2"></i>Cancel Edit';
                editBtn.className = 'bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-red-700 transition-colors';
                saveBtn.classList.remove('hidden');
                
                editableFields.forEach(field => {
                    const fieldName = field.dataset.field;
                    const displayElement = field.querySelector('.field-display');
                    originalValues[fieldName] = displayElement.textContent.trim();
                });
            } else {
                editBtn.innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Resume';
                editBtn.className = 'bg-purple-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-purple-700 transition-colors';
                saveBtn.classList.add('hidden');
                
                document.querySelectorAll('.edit-input').forEach(input => {
                    input.classList.add('hidden');
                });
                document.querySelectorAll('.field-display').forEach(display => {
                    display.classList.remove('hidden');
                });
                document.querySelectorAll('.editable-field').forEach(field => {
                    field.classList.remove('editing');
                });
            }
        }

        function saveResume() {
            const formData = new FormData();
            const editableFields = document.querySelectorAll('.editable-field');

            editableFields.forEach(field => {
                const fieldName = field.dataset.field;
                const input = field.querySelector('.edit-input');
                if (input && input.value.trim()) {
                    formData.append(fieldName, input.value.trim());
                }
            });

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            formData.append('_token', csrfToken);

            fetch(`/graduate/resume/{{ $resume->id }}/update`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Resume updated successfully!', 'success');
                    updateDisplayValues(formData);
                    toggleEditMode();
                } else {
                    showNotification(data.message || 'Error updating resume', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error updating resume. Please try again.', 'error');
            });
        }

        function updateDisplayValues(formData) {
            const editableFields = document.querySelectorAll('.editable-field');
            
            editableFields.forEach(field => {
                const fieldName = field.dataset.field;
                const value = formData.get(fieldName);
                
                if (value) {
                    const displayElement = field.querySelector('.field-display');
                    const inputElement = field.querySelector('.edit-input');
                    
                    displayElement.textContent = value;
                    
                    if (inputElement) {
                        inputElement.value = value;
                    }
                }
            });
        }

        function uploadProfilePicture(input) {
            if (input.files && input.files[0]) {
                const formData = new FormData();
                formData.append('profile_picture', input.files[0]);
                
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                formData.append('_token', csrfToken);

                fetch('/graduate/profile/picture', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('profile-image').src = data.profile_picture_url;
                        showNotification('Profile picture updated successfully!', 'success');
                    } else {
                        showNotification(data.message || 'Error uploading profile picture', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error uploading profile picture. Please try again.', 'error');
                });
            }
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 left-1/2 transform -translate-x-1/2 z-50 px-6 py-3 rounded-lg shadow-lg ${
                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        function downloadPDF() {
            const printWindow = window.open('', '_blank');
            const currentContent = document.documentElement.outerHTML;
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Resume - PDF</title>
                    <style>
                        @page {
                            size: A4;
                            margin: 0.25in;
                        }
                        @media print {
                            * {
                                -webkit-print-color-adjust: exact;
                                print-color-adjust: exact;
                            }
                            body { 
                                margin: 0;
                                padding: 0;
                                background: white;
                            }
                            .no-print { display: none !important; }
                        }
                    </style>
                </head>
                <body>
                    ${currentContent}
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.focus();
            
            setTimeout(() => {
                printWindow.print();
            }, 500);
        }

        function openCertificateModal() {
            document.getElementById('certificateModal').classList.remove('hidden');
        }

        function closeCertificateModal() {
            document.getElementById('certificateModal').classList.add('hidden');
            document.getElementById('certificateUploadForm').reset();
        }

        function deleteCertificate(id) {
            if (!confirm('Are you sure you want to delete this certificate?')) {
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/graduate/profile/certificates/${id}`;
            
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

        // Certificate upload form handler
        document.getElementById('certificateUploadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Validate file size
            const fileInput = document.getElementById('cert_file');
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB.');
                    return;
                }
            }
            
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
                    window.location.reload();
                    return;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success) {
                    showNotification('Certificate uploaded successfully!', 'success');
                    closeCertificateModal();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    alert('Error: ' + (data?.message || 'Failed to upload certificate'));
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error uploading certificate. Please try again.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const editableFields = document.querySelectorAll('.editable-field');
            
            editableFields.forEach(field => {
                field.addEventListener('click', function() {
                    if (isEditMode) {
                        const displayElement = this.querySelector('.field-display');
                        const inputElement = this.querySelector('.edit-input');
                        
                        if (displayElement && inputElement) {
                            displayElement.classList.add('hidden');
                            inputElement.classList.remove('hidden');
                            this.classList.add('editing');
                            inputElement.focus();
                        }
                    }
                });
                
                const inputElement = field.querySelector('.edit-input');
                if (inputElement) {
                    inputElement.addEventListener('blur', function() {
                        const field = this.closest('.editable-field');
                        const displayElement = field.querySelector('.field-display');
                        
                        displayElement.classList.remove('hidden');
                        this.classList.add('hidden');
                        field.classList.remove('editing');
                    });
                    
                    inputElement.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' && this.tagName !== 'TEXTAREA') {
                            this.blur();
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>

