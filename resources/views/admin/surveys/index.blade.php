@extends('layouts.dashboard')

@section('title', 'Alumni Surveys Management')

@section('content')
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-display font-bold text-gradient mb-3">Alumni Surveys Management</h1>
        <p class="text-lg text-gray-600 font-body">View and manage all alumni survey responses and submissions</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg">
                    <i class="fas fa-clipboard-list text-white text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ \App\Models\AlumniSurvey::count() }}</h3>
                    <p class="text-sm text-gray-600 font-medium">Total Surveys</p>
                </div>
            </div>
        </div>

        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg">
                    <i class="fas fa-check-circle text-white text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ \App\Models\AlumniSurvey::whereMonth('created_at', now()->month)->count() }}</h3>
                    <p class="text-sm text-gray-600 font-medium">This Month</p>
                </div>
            </div>
        </div>

        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ \App\Models\Graduate::count() > 0 ? round((\App\Models\AlumniSurvey::count() / \App\Models\Graduate::count()) * 100, 1) : 0 }}%</h3>
                    <p class="text-sm text-gray-600 font-medium">Response Rate</p>
                </div>
            </div>
        </div>

        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg">
                    <i class="fas fa-calendar-alt text-white text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ \App\Models\AlumniSurvey::whereDate('created_at', today())->count() }}</h3>
                    <p class="text-sm text-gray-600 font-medium">Today</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Surveys Table -->
    <div class="card-enhanced p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-display font-bold text-gray-900">Survey Responses</h2>
        </div>

        @if($surveys->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Respondent</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($surveys as $survey)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ $survey->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ optional($survey->graduate)->first_name && optional($survey->graduate)->last_name 
                                        ? optional($survey->graduate)->first_name . ' ' . optional($survey->graduate)->last_name 
                                        : optional($survey->user)->name ?? 'Unknown' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ optional($survey->user)->email ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $survey->submitted_at ? $survey->submitted_at->format('M d, Y g:i A') : ($survey->created_at ? $survey->created_at->format('M d, Y g:i A') : 'N/A') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('admin.surveys.show', $survey->id) }}" 
                                       class="text-blue-600 hover:text-blue-900 font-medium">
                                        <i class="fas fa-eye mr-1"></i>View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $surveys->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-clipboard-list text-gray-400 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No Survey Responses</h3>
                <p class="text-gray-600">No alumni surveys have been submitted yet.</p>
            </div>
        @endif
    </div>
@endsection
