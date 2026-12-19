@extends('layouts.app')

@section('title', 'Manage Content')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Content</h1>
                    <p class="mt-2 text-gray-600">All learning modules on the platform.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('master.content.categories') }}"
                        class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                        <i class="fas fa-folder mr-2"></i> Categories
                    </a>
                    <a href="{{ route('master.content.modules.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        <i class="fas fa-plus mr-2"></i> New Module
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif

            <!-- Categories summary -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                @foreach ($categories as $category)
                    <div class="skilldna-card bg-white">
                        <p class="text-sm font-medium text-gray-900">{{ $category->name }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $category->modules_count }} modules</p>
                    </div>
                @endforeach
            </div>

            <div class="skilldna-card bg-white overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th class="py-2 pr-4">Title</th>
                            <th class="py-2 pr-4">Category</th>
                            <th class="py-2 pr-4">Type</th>
                            <th class="py-2 pr-4">Difficulty</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2 pr-4">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($modules as $module)
                            <tr>
                                <td class="py-3 pr-4 text-gray-900">{{ $module->title }}</td>
                                <td class="py-3 pr-4 text-gray-700">{{ $module->category?->name ?? '—' }}</td>
                                <td class="py-3 pr-4 text-gray-700 capitalize">{{ $module->content_type }}</td>
                                <td class="py-3 pr-4 text-gray-700 capitalize">{{ $module->difficulty }}</td>
                                <td class="py-3 pr-4">
                                    @if ($module->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 text-gray-500">{{ $module->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">No content modules yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $modules->links() }}
            </div>
        </div>
    </div>
@endsection
