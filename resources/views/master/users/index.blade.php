@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Users</h1>
                    <p class="mt-2 text-gray-600">Manage every account on the platform.</p>
                </div>
                <a href="{{ route('master.users.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    <i class="fas fa-plus mr-2"></i> New User
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
            @endif

            <div class="skilldna-card bg-white overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th class="py-2 pr-4">Name</th>
                            <th class="py-2 pr-4">Email</th>
                            <th class="py-2 pr-4">Role</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2 pr-4">Activities</th>
                            <th class="py-2 pr-4">Joined</th>
                            <th class="py-2 pr-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($users as $user)
                            <tr>
                                <td class="py-3 pr-4 text-gray-900">{{ $user->first_name }} {{ $user->last_name }}</td>
                                <td class="py-3 pr-4 text-gray-700">{{ $user->email }}</td>
                                <td class="py-3 pr-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ $user->roles->pluck('name')->implode(', ') ?: 'no role' }}
                                    </span>
                                </td>
                                <td class="py-3 pr-4">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 text-gray-700">{{ $user->activities_count ?? 0 }}</td>
                                <td class="py-3 pr-4 text-gray-500">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="py-3 pr-4 text-right whitespace-nowrap">
                                    <a href="{{ route('master.users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-800 mr-3">Edit</a>

                                    <form action="{{ route('master.users.toggle-status', $user) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-amber-600 hover:text-amber-800 mr-3">
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('master.users.destroy', $user) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Delete this user? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
