@extends('layouts.dashboard')

@section('title', 'Create User Account')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-900">Create New User Account</h1>
        <p class="text-sm text-gray-600 mt-1">Create a new user account and optionally send credentials via email</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">Please fix the following errors:</p>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
            @csrf
            
            <!-- Basic Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i>Full Name *
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                           placeholder="Enter full name">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email Address *
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                           placeholder="Enter email address">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user-tag mr-2"></i>User Role *
                    </label>
                    <select id="role" name="role" required onchange="updateRoleDisplay(this)"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('role') border-red-500 @enderror">
                        <option value="">Select Role</option>
                        <option value="graduating" data-display="Graduating" {{ old('role') == 'graduating' ? 'selected' : '' }}>Graduating</option>
                        <option value="graduate" data-display="Graduate" {{ old('role') == 'graduate' ? 'selected' : '' }}>Graduate</option>
                        <option value="staff" data-display="Staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                    <input type="hidden" name="role_display" id="role_display" value="{{ old('role_display', '') }}">
                    @error('role')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" id="password" name="password" value="{{ old('password') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror"
                           placeholder="Leave blank for default password">
                    <p class="mt-1 text-sm text-gray-500">Default password: "password"</p>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Graduate Information (shown when role is graduate or graduating) -->
            <div id="graduate-info" class="space-y-6" style="display: none;">
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Graduate Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-id-card mr-2"></i>Student ID *
                            </label>
                            <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('student_id') border-red-500 @enderror"
                                   placeholder="Enter student ID">
                            @error('student_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="program" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-graduation-cap mr-2"></i>Program *
                            </label>
                            <select id="program" name="program"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('program') border-red-500 @enderror">
                                <option value="">Select Program</option>
                                <option value="Bachelor of Science in Information Technology" {{ old('program') == 'Bachelor of Science in Information Technology' ? 'selected' : '' }}>Bachelor of Science in Information Technology (BSIT)</option>
                                <option value="Bachelor of Technology and Livelihood Education" {{ old('program') == 'Bachelor of Technology and Livelihood Education' ? 'selected' : '' }}>Bachelor of Technology and Livelihood Education (Btled)</option>
                                <option value="Bachelor of Agricultural Technology" {{ old('program') == 'Bachelor of Agricultural Technology' ? 'selected' : '' }}>Bachelor of Agricultural Technology (BAT)</option>
                            </select>
                            @error('program')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label for="batch_year" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar mr-2"></i>Batch Year *
                            </label>
                            <input type="number" id="batch_year" name="batch_year" value="{{ old('batch_year') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('batch_year') border-red-500 @enderror"
                                   placeholder="Enter batch year" min="2000" max="{{ date('Y') + 10 }}">
                            @error('batch_year')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="graduation_date" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar-check mr-2"></i>Graduation Date
                            </label>
                            <input type="date" id="graduation_date" name="graduation_date" value="{{ old('graduation_date') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('graduation_date') border-red-500 @enderror">
                            @error('graduation_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Options -->
            <div class="border-t border-gray-200 pt-6">
                <div class="flex items-center">
                    <input type="checkbox" id="send_email" name="send_email" value="1" {{ old('send_email') ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="send_email" class="ml-2 block text-sm text-gray-700">
                        <i class="fas fa-envelope mr-1"></i>
                        Send account credentials via email
                    </label>
                </div>
                <p class="mt-1 text-sm text-gray-500">If checked, the user will receive their login credentials via email</p>
                <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Note:</strong> If email fails to send, the credentials will be displayed on screen for you to share manually.
                    </p>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4 pt-6">
                <a href="{{ route('admin.users') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-user-plus mr-2"></i>
                    Create User Account
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const graduateInfo = document.getElementById('graduate-info');
    const programField = document.getElementById('program');
    const batchYearField = document.getElementById('batch_year');
    const studentIdField = document.getElementById('student_id');
    const userForm = document.querySelector('form');
    const roleDisplayField = document.getElementById('role_display');

    // Map of role values to display names
    const roleDisplayMap = {
        'graduating': 'Graduating',
        'graduate': 'Graduate',
        'staff': 'Staff'
    };

    // Set the role display value
    function setRoleDisplay(role) {
        const displayValue = roleDisplayMap[role] || '';
        if (roleDisplayField) {
            roleDisplayField.value = displayValue;
            console.log('Setting role_display to:', displayValue, 'for role:', role);
            
            // Debug: Log the current state of the form
            console.log('Form data before submission:', {
                role: role,
                role_display: displayValue,
                formData: new FormData(document.querySelector('form'))
            });
        }
        return displayValue;
    }

    // Show/hide graduate info based on role selection
    function toggleGraduateInfo() {
        const isGraduateOrGraduating = roleSelect.value === 'graduate' || roleSelect.value === 'graduating';
        
        if (isGraduateOrGraduating) {
            graduateInfo.style.display = 'block';
            if (programField) programField.required = true;
            if (batchYearField) batchYearField.required = true;
            if (studentIdField) studentIdField.required = true;
        } else {
            graduateInfo.style.display = 'none';
            if (programField) programField.required = false;
            if (batchYearField) batchYearField.required = false;
            if (studentIdField) studentIdField.required = false;
        }
        
        // Update role display when toggling
        setRoleDisplay(roleSelect.value);
        
        // Force validation on all fields when toggling
        validateAllFields();
    }

    // Update role display text when role changes
    function updateRoleDisplay(select) {
        // Update the role display using our centralized function
        setRoleDisplay(select.value);
        
        // Toggle graduate info visibility based on role
        toggleGraduateInfo();
    }

    // Validate all fields
    function validateAllFields() {
        const role = roleSelect.value;
        let isValid = true;
        
        // Reset previous error highlights
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        // Remove existing error messages
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        
        // Check required fields
        if (!role) {
            showError(roleSelect, 'Please select a role');
            isValid = false;
        }
        
        // Check graduate fields if role is graduate or graduating
        if (role === 'graduate' || role === 'graduating') {
            if (!studentIdField || !studentIdField.value.trim()) {
                showError(studentIdField, 'Student ID is required');
                isValid = false;
            }
            if (!programField || !programField.value.trim()) {
                showError(programField, 'Program is required');
                isValid = false;
            }
            if (!batchYearField || !batchYearField.value.trim()) {
                showError(batchYearField, 'Batch year is required');
                isValid = false;
            }
        }
        
        return isValid;
    }
    
    // Show error message and highlight field
    function showError(field, message) {
        if (!field) return;
        
        field.classList.add('border-red-500', 'is-invalid');
        
        // Create or update error message
        let errorElement = field.nextElementSibling;
        while (errorElement && !errorElement.classList?.contains('error-message')) {
            errorElement = errorElement.nextElementSibling;
        }
        
        if (!errorElement || !errorElement.classList.contains('error-message')) {
            errorElement = document.createElement('p');
            errorElement.className = 'mt-1 text-sm text-red-600 error-message';
            field.parentNode.insertBefore(errorElement, field.nextSibling);
        }
        errorElement.textContent = message;
    }

    // Initialize on page load - show graduate fields if role is already selected (e.g., from validation errors)
    if (roleSelect.value === 'graduate' || roleSelect.value === 'graduating') {
        graduateInfo.style.display = 'block';
        if (programField) programField.required = true;
        if (batchYearField) batchYearField.required = true;
        if (studentIdField) studentIdField.required = true;
    }
    
    toggleGraduateInfo();
    updateRoleDisplay(roleSelect);
    
    // Add event listeners
    roleSelect.addEventListener('change', function() {
        toggleGraduateInfo();
        updateRoleDisplay(this);
    });
    
    // Add form submission handler
    userForm.addEventListener('submit', function(event) {
        // Ensure role_display is set before validation
        setRoleDisplay(roleSelect.value);
        
        // Ensure graduate fields are properly set as required/not required
        const isGraduateOrGraduating = roleSelect.value === 'graduate' || roleSelect.value === 'graduating';
        
        if (isGraduateOrGraduating) {
            if (studentIdField) studentIdField.required = true;
            if (programField) programField.required = true;
            if (batchYearField) batchYearField.required = true;
            if (graduateInfo) graduateInfo.style.display = 'block';
        } else {
            if (studentIdField) studentIdField.required = false;
            if (programField) programField.required = false;
            if (batchYearField) batchYearField.required = false;
        }
        
        // Let server-side validation handle errors
        // Client-side validation is just for UX, don't block submission
        // The server will return proper error messages if validation fails
    });
    
    // Add input event listeners to clear error state when user types
    const graduateFields = [studentIdField, programField, batchYearField].filter(field => field);
    graduateFields.forEach(field => {
        field.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
                let errorElement = this.nextElementSibling;
                while (errorElement && !errorElement.classList?.contains('error-message')) {
                    errorElement = errorElement.nextElementSibling;
                }
                if (errorElement && errorElement.classList.contains('error-message')) {
                    errorElement.remove();
                }
            }
        });
    });
});
</script>
@endsection
