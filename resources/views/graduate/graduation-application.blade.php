@extends('layouts.dashboard')

@section('title', 'Application for Graduation')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center space-x-4 mb-6">
            <div class="p-4 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl shadow-lg">
                <i class="fas fa-graduation-cap text-white text-3xl"></i>
            </div>
            <div>
                <h1 class="text-4xl font-display font-bold text-gradient mb-2">Application for Graduation</h1>
                <p class="text-lg text-gray-600 font-body">Submit your graduation application to the University Registrar</p>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-lg mb-6 shadow-sm" role="alert">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                <div>
                    <strong class="font-display font-bold">Application Submitted Successfully!</strong>
                    <span class="block sm:inline font-body">{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-lg mb-6 shadow-sm" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                <div>
                    <strong class="font-display font-bold">Error</strong>
                    <span class="block sm:inline font-body">{{ session('error') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-lg mb-6 shadow-sm" role="alert">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3 mt-1"></i>
                <div>
                    <strong class="font-display font-bold">Validation Error!</strong>
                    <ul class="mt-2 list-disc list-inside font-body">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Form Template Download Section -->
    <div class="card-enhanced p-6 mb-8 bg-blue-50 border border-blue-200">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center">
                <div class="p-3 bg-blue-600 rounded-xl mr-4">
                    <i class="fas fa-download text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-display font-bold text-blue-800">Download Application Form</h3>
                    <p class="text-blue-700 font-body">Download the graduation application form template to fill out and upload.</p>
                </div>
            </div>
            <a href="{{ route('graduate.graduation-application.download-template') }}" 
               class="btn-primary px-6 py-3 font-display font-semibold">
                <i class="fas fa-download mr-2"></i>Download Form Template
            </a>
        </div>
    </div>

    <!-- Upload Filled Form Section -->
    @php
        $pendingApplication = $graduate ? $graduate->graduationApplications()->where('status', 'pending')->first() : null;
        $latestApplication = $graduate ? $graduate->graduationApplications()->latest()->first() : null;
    @endphp
    
    <div class="card-enhanced p-6 mb-8 bg-green-50 border border-green-200">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center">
                <div class="p-3 bg-green-600 rounded-xl mr-4">
                    <i class="fas fa-upload text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-display font-bold text-green-800">Upload Application Form</h3>
                    <p class="text-green-700 font-body">Upload your completed graduation application form.</p>
                    @if($latestApplication && $latestApplication->filled_form_path)
                        <p class="text-sm text-green-600 mt-1">
                            <i class="fas fa-check-circle mr-1"></i>Form already uploaded
                        </p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if($latestApplication && $latestApplication->filled_form_path)
                    <a href="{{ asset('storage/' . $latestApplication->filled_form_path) }}" 
                       target="_blank"
                       class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors font-display font-semibold">
                        <i class="fas fa-eye mr-2"></i>View Uploaded Form
                    </a>
                @endif
                <form id="uploadFilledFormForm" enctype="multipart/form-data" class="inline">
                    @csrf
                    @if($latestApplication)
                        <input type="hidden" name="application_id" value="{{ $latestApplication->id }}">
                    @endif
                    <input type="file" 
                           name="filled_form" 
                           id="filledFormInput" 
                           accept=".pdf,.doc,.docx"
                           class="hidden"
                           onchange="uploadFilledForm()">
                    <button type="button" 
                            onclick="document.getElementById('filledFormInput').click()"
                            class="btn-primary px-6 py-3 font-display font-semibold">
                        <i class="fas fa-upload mr-2"></i>{{ ($latestApplication && $latestApplication->filled_form_path) ? 'Replace Form' : 'Upload Application' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
function uploadFilledForm() {
    const form = document.getElementById('uploadFilledFormForm');
    const formData = new FormData(form);
    const fileInput = document.getElementById('filledFormInput');
    
    if (!fileInput.files[0]) {
        return;
    }
    
    formData.append('filled_form', fileInput.files[0]);
    
    // Show loading state
    const button = fileInput.nextElementSibling;
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
    
    fetch('{{ route("graduate.graduation-application.upload-filled-form") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Application form uploaded successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
            button.disabled = false;
            button.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while uploading the form.');
        button.disabled = false;
        button.innerHTML = originalText;
    });
}
</script>
@endsection