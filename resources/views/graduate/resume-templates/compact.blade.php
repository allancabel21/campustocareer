<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $graduate->first_name ?? 'Graduate' }} {{ $graduate->last_name ?? 'Resume' }} - Resume</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            line-height: 1.2;
        }
        
        .profile-picture {
            width: 80px;
            height: 100px;
            object-fit: cover;
            border: 1px solid #374151;
            border-radius: 2px;
        }
        
        .section-header {
            font-weight: 700;
            font-size: 12px;
            text-decoration: underline;
            margin-bottom: 6px;
            color: #111827;
            text-transform: uppercase;
        }
        
        .personal-data {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 12px;
        }
        
        .data-label {
            font-weight: 500;
            color: #374151;
            font-size: 10px;
        }
        
        .data-value {
            color: #111827;
            font-size: 10px;
        }
        
        .education-item, .employment-item {
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .education-item:last-child, .employment-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .institution, .company {
            font-weight: 600;
            color: #111827;
            margin-bottom: 2px;
            font-size: 10px;
        }
        
        .degree, .position {
            color: #374151;
            margin-bottom: 2px;
            font-size: 10px;
        }
        
        .period {
            color: #6b7280;
            font-size: 9px;
        }
        
        .skills-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
        }
        
        .skill-item {
            font-size: 10px;
            color: #374151;
        }
        
        .skill-bar {
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .skill-progress {
            height: 100%;
            background: #374151;
            border-radius: 2px;
        }
        .certificate-thumb {
            width: 56px; height: 70px; object-fit: cover; border-radius: 2px; cursor: pointer;
            border: 1px solid #e5e7eb; transition: box-shadow 0.2s;
        }
        .certificate-thumb:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .cert-viewer-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.85); z-index: 9999;
            display: flex; align-items: center; justify-content: center; padding: 0.5rem;
        }
        .cert-viewer-content { max-width: 95vw; max-height: 95vh; position: relative; }
        .cert-viewer-content img { max-width: 100%; max-height: 90vh; object-fit: contain; display: block; }
        .cert-viewer-content iframe { width: 90vw; height: 90vh; border: none; }
        .cert-viewer-close {
            position: absolute; top: -38px; right: 0; background: #fff; color: #333;
            width: 32px; height: 32px; border-radius: 50%; border: none; cursor: pointer;
            font-size: 1.1rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.2);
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
                font-size: 10px;
                line-height: 1.1;
                background: white;
            }
            .no-print { display: none !important; }
            .container { 
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .bg-gray-100 {
                background: white !important;
            }
            .mb-8, .mb-6 {
                margin-bottom: 4px !important;
            }
            .p-4, .p-6 {
                padding: 4px !important;
            }
            .space-y-3 > * + * {
                margin-top: 3px !important;
            }
            .section-header {
                font-size: 11px;
                margin-bottom: 4px;
            }
            .personal-data {
                gap: 2px 8px;
            }
            .education-item, .employment-item {
                margin-bottom: 6px;
                padding-bottom: 4px;
            }
            h1 {
                font-size: 18px;
                margin-bottom: 8px;
            }
            .profile-picture {
                width: 70px;
                height: 85px;
            }
        }
        
        .editable-field {
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .editable-field:hover {
            background-color: #f8fafc;
            border-radius: 2px;
            padding: 1px 2px;
        }
        
        .editable-field.editing {
            background-color: #eff6ff;
            border: 1px solid #3b82f6;
            border-radius: 2px;
            padding: 2px;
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
            top: -20px;
            left: 0;
            background: #1e3a8a;
            color: white;
            padding: 1px 6px;
            border-radius: 2px;
            font-size: 9px;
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
<body class="bg-gray-100">
    <!-- Action Buttons -->
    <div class="no-print fixed top-4 right-4 z-50 flex gap-2">
        <button onclick="openCertificateModal()" class="bg-yellow-600 text-white px-3 py-1 rounded text-sm shadow-lg hover:bg-yellow-700 transition-colors">
            <i class="fas fa-certificate mr-1"></i>Add Cert
        </button>
        <button id="editBtn" onclick="toggleEditMode()" class="bg-purple-600 text-white px-3 py-1 rounded text-sm shadow-lg hover:bg-purple-700 transition-colors">
            <i class="fas fa-edit mr-1"></i>Edit
        </button>
        <button id="saveBtn" onclick="saveResume()" class="bg-green-600 text-white px-3 py-1 rounded text-sm shadow-lg hover:bg-green-700 transition-colors hidden">
            <i class="fas fa-save mr-1"></i>Save
        </button>
        <button onclick="printResume()" class="bg-blue-600 text-white px-3 py-1 rounded text-sm shadow-lg hover:bg-blue-700 transition-colors">
            <i class="fas fa-print mr-1"></i>Print
        </button>
        <button onclick="window.close()" class="bg-gray-600 text-white px-3 py-1 rounded text-sm shadow-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-times mr-1"></i>Close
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
        
        // Ensure all content fields are strings to prevent explode() errors
        $stringFields = ['address', 'contact_number', 'email', 'first_name', 'last_name', 'birth_date', 'place_of_birth', 'civil_status', 'citizenship', 'religion', 'height', 'weight', 'father_name', 'mother_name', 'sss_number', 'tin_number', 'program', 'student_id', 'batch_year', 'graduation_date', 'current_company', 'current_position', 'employment_start_date', 'skills', 'software', 'languages', 'work_experience', 'education', 'references'];
        foreach ($stringFields as $field) {
            if (isset($resumeContent[$field]) && !is_string($resumeContent[$field])) {
                $resumeContent[$field] = is_array($resumeContent[$field]) ? implode("\n", $resumeContent[$field]) : (string) $resumeContent[$field];
            }
        }
    @endphp

    <div class="container max-w-4xl mx-auto bg-white shadow-2xl p-6">
        <!-- Header Section with Profile Picture -->
        <div class="flex justify-between items-start mb-4">
            <!-- Contact Information -->
            <div class="flex-1">
                <!-- Name -->
                @php
                    $fullName = $resumeContent['full_name'] ?? ($graduate->first_name && $graduate->last_name ? trim($graduate->first_name . ' ' . $graduate->last_name) : ($graduate->first_name ?? $graduate->last_name ?? ($resumeContent['first_name'] ?? '') . ' ' . ($resumeContent['last_name'] ?? '')));
                    $fullName = trim($fullName) ?: 'Full Name';
                @endphp
                <h1 class="text-xl font-bold text-gray-900 underline mb-2">
                    <div class="editable-field" data-field="full_name" data-type="text">
                        <span class="field-display">{{ strtoupper($fullName) }}</span>
                        <input type="text" class="edit-input hidden" value="{{ $fullName }}">
                        <div class="edit-hint">Click to edit full name</div>
                    </div>
                </h1>
                
                <div class="text-xs text-gray-700 space-y-1">
                    <div class="editable-field" data-field="address" data-type="text">
                        <span class="field-display">{{ $resumeContent['address'] ?? $graduate->present_address ?? 'Address not provided' }}</span>
                        <input type="text" class="edit-input hidden" value="{{ $resumeContent['address'] ?? $graduate->present_address ?? 'Address not provided' }}">
                        <div class="edit-hint">Click to edit address</div>
                    </div>
                    <div class="editable-field" data-field="contact_number" data-type="text">
                        <span class="field-display">{{ $resumeContent['contact_number'] ?? $graduate->contact_number ?? '+63 912 345 6789' }}</span>
                        <input type="text" class="edit-input hidden" value="{{ $resumeContent['contact_number'] ?? $graduate->contact_number ?? '+63 912 345 6789' }}">
                        <div class="edit-hint">Click to edit phone</div>
                    </div>
                    <div class="editable-field" data-field="email" data-type="text">
                        <span class="field-display">{{ $resumeContent['email'] ?? $graduate->user->email ?? 'email@example.com' }}</span>
                        <input type="text" class="edit-input hidden" value="{{ $resumeContent['email'] ?? $graduate->user->email ?? 'email@example.com' }}">
                        <div class="edit-hint">Click to edit email</div>
                    </div>
                </div>
            </div>
            
            <!-- Profile Picture -->
            <div class="flex-shrink-0 ml-4">
                <div class="relative">
                    <img src="{{ $graduate->profile_picture ? route('graduate.profile.picture.display') : asset('images/default-avatar.svg') }}" 
                         alt="Profile Picture" 
                         class="profile-picture"
                         id="profile-image">
                    
                    <!-- Change Photo Button -->
                    <button onclick="document.getElementById('profile-upload').click()" 
                            class="absolute bottom-0 right-0 bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-blue-700 transition-colors no-print">
                        <i class="fas fa-camera"></i>
                    </button>
                    
                    <!-- Hidden File Input -->
                    <input type="file" id="profile-upload" accept="image/*" class="hidden" onchange="uploadProfilePicture(this)">
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-2 gap-4">
            <!-- Left Column -->
            <div class="space-y-3">
                <!-- Personal Data Section -->
                <div>
                    <h2 class="section-header">Personal Data</h2>
                    <div class="personal-data">
                        <div class="flex">
                            <span class="data-label w-20">Birth Date:</span>
                            <div class="editable-field" data-field="birth_date" data-type="text">
                                <span class="data-value field-display">{{ $resumeContent['birth_date'] ?? ($graduate->birth_date ? \Carbon\Carbon::parse($graduate->birth_date)->format('M d, Y') : 'Not provided') }}</span>
                                <input type="text" class="edit-input hidden" value="{{ $resumeContent['birth_date'] ?? ($graduate->birth_date ? \Carbon\Carbon::parse($graduate->birth_date)->format('M d, Y') : 'Not provided') }}">
                                <div class="edit-hint">Click to edit birth date</div>
                            </div>
                        </div>
                        <div class="flex">
                            <span class="data-label w-20">Place:</span>
                            <div class="editable-field" data-field="place_of_birth" data-type="text">
                                <span class="data-value field-display">{{ $resumeContent['place_of_birth'] ?? $graduate->place_of_birth ?? 'Not provided' }}</span>
                                <input type="text" class="edit-input hidden" value="{{ $resumeContent['place_of_birth'] ?? $graduate->place_of_birth ?? 'Not provided' }}">
                                <div class="edit-hint">Click to edit place of birth</div>
                            </div>
                        </div>
                        <div class="flex">
                            <span class="data-label w-20">Status:</span>
                            <div class="editable-field" data-field="civil_status" data-type="text">
                                <span class="data-value field-display">{{ $resumeContent['civil_status'] ?? $graduate->civil_status ?? 'Not provided' }}</span>
                                <input type="text" class="edit-input hidden" value="{{ $resumeContent['civil_status'] ?? $graduate->civil_status ?? 'Not provided' }}">
                                <div class="edit-hint">Click to edit civil status</div>
                            </div>
                        </div>
                        <div class="flex">
                            <span class="data-label w-20">Citizenship:</span>
                            <div class="editable-field" data-field="citizenship" data-type="text">
                                <span class="data-value field-display">{{ $resumeContent['citizenship'] ?? $graduate->citizenship ?? 'Filipino' }}</span>
                                <input type="text" class="edit-input hidden" value="{{ $resumeContent['citizenship'] ?? $graduate->citizenship ?? 'Filipino' }}">
                                <div class="edit-hint">Click to edit citizenship</div>
                            </div>
                        </div>
                        <div class="flex">
                            <span class="data-label w-20">Religion:</span>
                            <div class="editable-field" data-field="religion" data-type="text">
                                <span class="data-value field-display">{{ $resumeContent['religion'] ?? $graduate->religion ?? 'Not provided' }}</span>
                                <input type="text" class="edit-input hidden" value="{{ $resumeContent['religion'] ?? $graduate->religion ?? 'Not provided' }}">
                                <div class="edit-hint">Click to edit religion</div>
                            </div>
                        </div>
                        <div class="flex">
                            <span class="data-label w-20">Height:</span>
                            <div class="editable-field" data-field="height" data-type="text">
                                <span class="data-value field-display">{{ $resumeContent['height'] ?? $graduate->height ?? 'Not provided' }}</span>
                                <input type="text" class="edit-input hidden" value="{{ $resumeContent['height'] ?? $graduate->height ?? 'Not provided' }}">
                                <div class="edit-hint">Click to edit height</div>
                            </div>
                        </div>
                        <div class="flex">
                            <span class="data-label w-20">Weight:</span>
                            <div class="editable-field" data-field="weight" data-type="text">
                                <span class="data-value field-display">{{ $resumeContent['weight'] ?? $graduate->weight ?? 'Not provided' }}</span>
                                <input type="text" class="edit-input hidden" value="{{ $resumeContent['weight'] ?? $graduate->weight ?? 'Not provided' }}">
                                <div class="edit-hint">Click to edit weight</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Skills Section (from Complete Profile: skills with proficiency) -->
                <div>
                    <h2 class="section-header">Skills</h2>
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
                    @if(!empty($sp) && is_array($sp))
                    <div class="space-y-2">
                        @foreach($skillsForResume as $item)
                        @php
                            $name = is_array($item) ? ($item['name'] ?? '') : (string)$item;
                            $pct = is_array($item) ? (int)($item['percentage'] ?? 80) : 80;
                        @endphp
                        @if($name !== '')
                        <div>
                            <div class="flex justify-between text-xs mb-0.5">
                                <span class="data-value">{{ $name }}</span>
                                <span class="text-gray-500">{{ $pct }}%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: {{ max(0, min(100, $pct)) }}%"></div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @else
                    <div class="editable-field" data-field="skills" data-type="textarea">
                        <div class="field-display text-xs text-gray-700">
                            {{ $resumeContent['skills'] ?? '• Programming Languages: PHP, JavaScript, Python\n• Web Development: HTML, CSS, Laravel\n• Database: MySQL, PostgreSQL\n• Tools: Git, VS Code, Docker' }}
                        </div>
                        <textarea class="edit-input hidden" rows="6">{{ $resumeContent['skills'] ?? '• Programming Languages: PHP, JavaScript, Python\n• Web Development: HTML, CSS, Laravel\n• Database: MySQL, PostgreSQL\n• Tools: Git, VS Code, Docker' }}</textarea>
                        <div class="edit-hint">Click to edit skills</div>
                    </div>
                    @endif
                </div>

                <!-- Software Skills -->
                <div>
                    <h2 class="section-header">Software</h2>
                    <div class="editable-field" data-field="software" data-type="textarea">
                        <div class="field-display text-xs text-gray-700">
                            {{ $resumeContent['software'] ?? '• Microsoft Office Suite\n• Adobe Creative Suite\n• Visual Studio Code\n• Git Version Control' }}
                        </div>
                        <textarea class="edit-input hidden" rows="4">{{ $resumeContent['software'] ?? '• Microsoft Office Suite\n• Adobe Creative Suite\n• Visual Studio Code\n• Git Version Control' }}</textarea>
                        <div class="edit-hint">Click to edit software</div>
                    </div>
                </div>

                <!-- Languages (from Complete Profile) -->
                <div>
                    <h2 class="section-header">Languages</h2>
                    @php
                        $langs = $graduate->languages_with_proficiency ?? [];
                    @endphp
                    @if(!empty($langs))
                    <div class="space-y-1 text-xs text-gray-700">
                        @foreach($langs as $l)
                        @if(!empty($l['name']))
                        <div class="flex justify-between">
                            <span class="data-value">{{ $l['name'] }}</span>
                            <span class="text-gray-500">({{ $l['proficiency'] ?? 'Fluent' }})</span>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @else
                    <div class="editable-field" data-field="languages" data-type="textarea">
                        <div class="field-display text-xs text-gray-700">
                            {{ $resumeContent['languages'] ?? '• English (Fluent)\n• Filipino (Native)\n• Cebuano (Native)' }}
                        </div>
                        <textarea class="edit-input hidden" rows="3">{{ $resumeContent['languages'] ?? '• English (Fluent)\n• Filipino (Native)\n• Cebuano (Native)' }}</textarea>
                        <div class="edit-hint">Click to edit languages</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-3">
                <!-- Educational Background Section -->
                <div>
                    <h2 class="section-header">Education</h2>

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
                    <div class="education-item">
                        <div class="institution">{{ $graduate->college_institution ?? 'College / University' }}</div>
                        <div class="degree">
                            {{ $graduate->college_school ?? $graduate->program ?? 'Degree / Program' }}
                            @if($graduate->college_units)
                                &mdash; Units Earned: {{ $graduate->college_units }}
                            @endif
                        </div>
                        <div class="period">
                            @if($graduate->college_year_start || $graduate->college_year)
                                {{ $graduate->college_year_start ?? 'Year Started' }} - {{ $graduate->college_year ?? 'Year Graduated' }}
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Masteral -->
                    @if($hasMasteral)
                    <div class="education-item">
                        <div class="institution">{{ $graduate->masteral_institution ?? 'Graduate School' }}</div>
                        <div class="degree">
                            {{ $graduate->masteral_school ?? 'Masteral Program' }}
                            @if($graduate->masteral_units)
                                &mdash; Units Earned: {{ $graduate->masteral_units }}
                            @endif
                        </div>
                        <div class="period">
                            @if($graduate->masteral_year_start || $graduate->masteral_year)
                                {{ $graduate->masteral_year_start ?? 'Year Started' }} - {{ $graduate->masteral_year ?? 'Year Graduated' }}
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Doctoral -->
                    @if($hasDoctoral)
                    <div class="education-item">
                        <div class="institution">{{ $graduate->doctoral_institution ?? 'Doctoral School' }}</div>
                        <div class="degree">
                            {{ $graduate->doctoral_school ?? 'Doctoral Program' }}
                            @if($graduate->doctoral_units)
                                &mdash; Units Earned: {{ $graduate->doctoral_units }}
                            @endif
                        </div>
                        <div class="period">
                            @if($graduate->doctoral_year_start || $graduate->doctoral_year)
                                {{ $graduate->doctoral_year_start ?? 'Year Started' }} - {{ $graduate->doctoral_year ?? 'Year Graduated' }}
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Senior High -->
                    @if($hasSeniorHigh)
                    <div class="education-item">
                        <div class="institution">{{ $graduate->seniorhigh_school }}</div>
                        <div class="degree">Senior High School</div>
                        <div class="period">
                            @if($graduate->seniorhigh_year_start || $graduate->seniorhigh_year)
                                {{ $graduate->seniorhigh_year_start ?? 'Year Started' }} - {{ $graduate->seniorhigh_year ?? 'Year Graduated' }}
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- High School -->
                    @if($hasHighSchool)
                    <div class="education-item">
                        <div class="institution">{{ $graduate->highschool_school }}</div>
                        <div class="degree">Secondary / High School</div>
                        <div class="period">
                            @if($graduate->highschool_year_start || $graduate->highschool_year)
                                {{ $graduate->highschool_year_start ?? 'Year Started' }} - {{ $graduate->highschool_year ?? 'Year Graduated' }}
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Elementary -->
                    @if($hasElementary)
                    <div class="education-item">
                        <div class="institution">{{ $graduate->elementary_school }}</div>
                        <div class="degree">Elementary</div>
                        <div class="period">
                            @if($graduate->elementary_year_start || $graduate->elementary_year)
                                {{ $graduate->elementary_year_start ?? 'Year Started' }} - {{ $graduate->elementary_year ?? 'Year Graduated' }}
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Employment History Section -->
                <div>
                    <h2 class="section-header">Experience</h2>
                    
                    @if($graduate->is_employed && $graduate->current_position)
                    <div class="employment-item">
                        <div class="editable-field" data-field="current_company" data-type="text">
                            <div class="company field-display">{{ $resumeContent['current_company'] ?? $graduate->current_company ?? 'Company Name' }}</div>
                            <input type="text" class="edit-input hidden" value="{{ $resumeContent['current_company'] ?? $graduate->current_company ?? 'Company Name' }}">
                            <div class="edit-hint">Click to edit company</div>
                        </div>
                        <div class="editable-field" data-field="current_position" data-type="text">
                            <div class="position field-display">{{ $resumeContent['current_position'] ?? $graduate->current_position }}</div>
                            <input type="text" class="edit-input hidden" value="{{ $resumeContent['current_position'] ?? $graduate->current_position }}">
                            <div class="edit-hint">Click to edit position</div>
                        </div>
                        <div class="editable-field" data-field="employment_period" data-type="text">
                            <div class="period field-display">
                                {{ $resumeContent['employment_period'] ?? ($graduate->employment_start_date ? \Carbon\Carbon::parse($graduate->employment_start_date)->format('M Y') . ' - Present' : 'Current') }}
                            </div>
                            <input type="text" class="edit-input hidden" value="{{ $resumeContent['employment_period'] ?? ($graduate->employment_start_date ? \Carbon\Carbon::parse($graduate->employment_start_date)->format('M Y') . ' - Present' : 'Current') }}">
                            <div class="edit-hint">Click to edit employment period</div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Sample Employment Entry -->
                    <div class="employment-item">
                        <div class="company">Tech Solutions Inc.</div>
                        <div class="position">Project Coordinator</div>
                        <div class="period">Jun 2020 - Aug 2022</div>
                    </div>
                </div>

                <!-- Certifications & Achievements Section -->
                <div>
                    <h2 class="section-header">Certifications</h2>
                    <div id="certificates-container">
                        @if(isset($certificates) && $certificates->count() > 0)
                            @foreach($certificates as $certificate)
                            @php
                                $ext = strtolower(pathinfo($certificate->file_path, PATHINFO_EXTENSION));
                                $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                $certUrl = route('graduate.profile.certificates.file', $certificate->id);
                            @endphp
                            <div class="education-item certificate-item flex gap-2 items-start" data-id="{{ $certificate->id }}">
                                @if($isImg)
                                <img src="{{ $certUrl }}" alt="{{ $certificate->title }}" class="certificate-thumb no-print flex-shrink-0"
                                     onclick="openCertificateViewer('{{ $certUrl }}', true)" title="Click to view full size">
                                @endif
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="institution">{{ $certificate->title }}</div>
                                            <div class="period">
                                                {{ $certificate->created_at->format('M Y') }}
                                                @if($isImg)
                                                    | <a href="#" onclick="openCertificateViewer('{{ $certUrl }}', true); return false;" class="text-blue-600 hover:underline">View full size</a>
                                                @elseif($ext === 'pdf')
                                                    | <a href="#" onclick="openCertificateViewer('{{ $certUrl }}', false); return false;" class="text-blue-600 hover:underline">View full size</a>
                                                    | <a href="{{ $certUrl }}" target="_blank" class="text-blue-600 hover:underline">Download</a>
                                                @else
                                                    | <a href="{{ $certUrl }}" target="_blank" class="text-blue-600 hover:underline">Download</a>
                                                @endif
                                            </div>
                                        </div>
                                        <button onclick="deleteCertificate({{ $certificate->id }})" class="no-print text-red-600 hover:text-red-800 ml-2" title="Delete">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-2 text-gray-500 text-xs">
                                <i class="fas fa-certificate mb-1"></i>
                                <p>No certificates yet. Click "Add Cert" to upload.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- References Section -->
                <div>
                    <h2 class="section-header">References</h2>
                    <div class="editable-field" data-field="references" data-type="textarea">
                        <div class="field-display text-xs text-gray-700">
                            {{ $resumeContent['references'] ?? 'Available upon request' }}
                        </div>
                        <textarea class="edit-input hidden" rows="3">{{ $resumeContent['references'] ?? 'Available upon request' }}</textarea>
                        <div class="edit-hint">Click to edit references</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                editBtn.innerHTML = '<i class="fas fa-times mr-1"></i>Cancel';
                editBtn.className = 'bg-red-600 text-white px-3 py-1 rounded text-sm shadow-lg hover:bg-red-700 transition-colors';
                saveBtn.classList.remove('hidden');
                
                // Store original values
                editableFields.forEach(field => {
                    const fieldName = field.dataset.field;
                    const displayElement = field.querySelector('.field-display');
                    originalValues[fieldName] = displayElement.textContent.trim();
                });
            } else {
                editBtn.innerHTML = '<i class="fas fa-edit mr-1"></i>Edit';
                editBtn.className = 'bg-purple-600 text-white px-3 py-1 rounded text-sm shadow-lg hover:bg-purple-700 transition-colors';
                saveBtn.classList.add('hidden');
                
                // Hide all edit inputs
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

            // Add CSRF token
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

        function printResume() {
            window.print();
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 left-1/2 transform -translate-x-1/2 z-50 px-4 py-2 rounded text-sm shadow-lg ${
                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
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

        // Add event listeners for editable fields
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
