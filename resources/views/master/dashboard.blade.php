@extends('layouts.app')

@section('title', 'Master Dashboard')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Platform Overview</h1>
                <p class="mt-2 text-gray-600">A snapshot of everything happening across SkillDNA.</p>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="skilldna-card bg-gradient-to-br from-indigo-50 to-indigo-100">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Users</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_users']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="skilldna-card bg-gradient-to-br from-blue-50 to-blue-100">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-child text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Active Children</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['active_children']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="skilldna-card bg-gradient-to-br from-green-50 to-green-100">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-friends text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Active Parents</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['active_parents']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="skilldna-card bg-gradient-to-br from-purple-50 to-purple-100">
                    <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-book-open text-white text-xl"></i>
                    </div>
                    <div class="ml-4 -mt-10 pl-16">
                        <p class="text-sm font-medium text-gray-600">Active Content</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_content']) }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                <div class="skilldna-card bg-white">
                    <p class="text-sm font-medium text-gray-600">Active Impact Projects</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['active_projects']) }}</p>
                </div>
                <div class="skilldna-card bg-white">
                    <p class="text-sm font-medium text-gray-600">Total Family Impact</p>
                    <p class="text-2xl font-semibold text-gray-900">${{ number_format($stats['total_impact'], 2) }}</p>
                </div>
                <div class="skilldna-card bg-white">
                    <p class="text-sm font-medium text-gray-600">Activities Today</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['today_activities']) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent registrations -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Registrations</h2>
                    <div class="skilldna-card bg-white">
                        @if ($recentRegistrations->count() > 0)
                            <ul class="divide-y divide-gray-200">
                                @foreach ($recentRegistrations as $user)
                                    <li class="py-3 flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $user->first_name }} {{ $user->last_name }}</p>
                                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                {{ $user->roles->pluck('name')->implode(', ') ?: 'no role' }}
                                            </span>
                                            <p class="text-xs text-gray-400 mt-1">{{ $user->created_at->diffForHumans() }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500 text-center py-8">No registrations yet.</p>
                        @endif
                    </div>
                </div>

                <!-- Recent activities -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Activities</h2>
                    <div class="skilldna-card bg-white">
                        @if ($recentActivities->count() > 0)
                            <ul class="divide-y divide-gray-200">
                                @foreach ($recentActivities as $activity)
                                    <li class="py-3">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $activity->child?->full_name ?? 'Unknown child' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $activity->contentModule?->title ?? $activity->title }}
                                        </p>
                                        <p class="text-xs text-gray-400">{{ $activity->created_at->diffForHumans() }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500 text-center py-8">No activity yet.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Growth (last 30 days), simple table -->
            <div class="mt-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Platform Growth (Last 30 Days)</h2>
                <div class="skilldna-card bg-white overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="text-left text-gray-500">
                                <th class="py-2 pr-4">Date</th>
                                <th class="py-2 pr-4">Registrations</th>
                                <th class="py-2 pr-4">Activities</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach (array_slice($growthData, -7) as $day)
                                <tr>
                                    <td class="py-2 pr-4 text-gray-900">{{ $day['date'] }}</td>
                                    <td class="py-2 pr-4 text-gray-700">{{ $day['registrations'] }}</td>
                                    <td class="py-2 pr-4 text-gray-700">{{ $day['activities'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p class="text-xs text-gray-400 mt-2">Showing the last 7 of 31 days tracked.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
