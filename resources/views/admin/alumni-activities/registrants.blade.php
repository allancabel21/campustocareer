@extends('layouts.dashboard')

@section('title', 'Activity Registrants')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center mb-4">
            @php
                $backRoute = auth()->user()->isAdmin() ? 'admin.alumni-activities' : 'staff.alumni-activities';
            @endphp
            <a href="{{ route($backRoute) }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Registrants: {{ $alumniActivity->title }}</h1>
        </div>
        <p class="text-gray-600">
            {{ $alumniActivity->formatted_event_date }}
            @if($alumniActivity->location)
                · {{ $alumniActivity->location }}
            @endif
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-900">Who Registered</h2>
            <p class="text-sm text-gray-600 mt-1">Mark whether each person attended the activity.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registered At</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Attended</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($registrations as $reg)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                @if($reg->user->graduate)
                                    {{ trim($reg->user->graduate->first_name . ' ' . $reg->user->graduate->last_name) ?: $reg->user->name }}
                                @else
                                    {{ $reg->user->name }}
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $reg->user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $reg->registered_at ? $reg->registered_at->format('M d, Y g:i A') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $routePrefix = auth()->user()->isAdmin() ? 'admin' : 'staff';
                                $updateRoute = route($routePrefix . '.alumni-activities.registration.attended', $reg);
                            @endphp
                            <select class="attended-select border border-gray-300 rounded px-2 py-1 text-sm"
                                    data-url="{{ $updateRoute }}"
                                    data-registration-id="{{ $reg->id }}"
                                    onchange="updateAttended(this)">
                                <option value="" disabled {{ $reg->attended === null ? 'selected' : '' }}></option>
                                <option value="1" {{ $reg->attended === true ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $reg->attended === false ? 'selected' : '' }}>No</option>
                            </select>
                            <span class="ml-2 text-xs text-gray-400 attended-feedback" data-for="{{ $reg->id }}"></span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-users text-4xl mb-4 block text-gray-300"></i>
                            No one has registered for this activity yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateAttended(selectEl) {
    const value = selectEl.value;
    if (value === '') return;
    const url = selectEl.getAttribute('data-url');
    const id = selectEl.getAttribute('data-registration-id');
    const token = document.querySelector('meta[name="csrf-token"]') && document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const feedback = document.querySelector('.attended-feedback[data-for="' + id + '"]');
    if (feedback) feedback.textContent = 'Saving...';
    fetch(url, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({ attended: value, _token: token })
    })
    .then(r => r.json())
    .then(data => {
        if (feedback) {
            feedback.textContent = data.success ? 'Saved' : (data.message || '');
            if (data.success) setTimeout(() => { feedback.textContent = ''; }, 2000);
        }
    })
    .catch(() => {
        if (feedback) feedback.textContent = 'Error';
    });
}
</script>
@endpush
@endsection
