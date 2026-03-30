@extends('layouts.dashboard')

@section('title', 'Alumni Survey')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Graduate Tracer Survey (GTS)</h1>
        <p class="text-gray-600">Your feedback helps us track graduate outcomes and improve our programs.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded flex items-center">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        </div>
    @endif

    @if($mySurvey)
        {{-- Has submitted: show summary and Edit / Delete --}}
        <div class="bg-white shadow-lg rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900">Your Survey Response</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check mr-1"></i> Submitted
                    </span>
                </div>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-4">
                    Submitted on
                    <strong>{{ $mySurvey->submitted_at ? $mySurvey->submitted_at->format('F j, Y \a\t g:i A') : $mySurvey->created_at->format('F j, Y \a\t g:i A') }}</strong>
                </p>
                <p class="text-sm text-gray-500 mb-6">
                    You can edit your responses (for example, if you are now employed) or delete this response and submit again.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('graduate.survey.edit', $mySurvey->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-edit mr-2"></i>Edit Survey
                    </a>
                    <button type="button" onclick="confirmDelete({{ $mySurvey->id }})" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <i class="fas fa-trash mr-2"></i>Delete Survey
                    </button>
                </div>
            </div>
        </div>

        <form id="delete-form" method="POST" action="{{ route('graduate.survey.destroy', $mySurvey->id) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
        <script>
            function confirmDelete(id) {
                if (confirm('Are you sure you want to delete your survey response? You can submit again later.')) {
                    document.getElementById('delete-form').submit();
                }
            }
        </script>
    @else
        {{-- No submission: show Take Survey --}}
        <div class="bg-white shadow-lg rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-blue-50">
                <h2 class="text-xl font-semibold text-gray-900">Take the Survey</h2>
                <p class="text-sm text-gray-600 mt-1">Fields from your Complete Profile will be pre-filled where applicable.</p>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-6">
                    Complete the Graduate Tracer Survey to help us track outcomes and improve our programs. Your name, address, email, and other details from your profile will be filled in automatically.
                </p>
                <a href="{{ route('graduate.survey.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    <i class="fas fa-clipboard-list mr-2"></i>Take Survey
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
