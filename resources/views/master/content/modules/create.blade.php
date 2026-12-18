@extends('layouts.app')

@section('title', 'New Content Module')

@section('content')
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">New Content Module</h1>
                    <p class="mt-2 text-gray-600">Add a video, article, quiz, or interactive module.</p>
                </div>
                <a href="{{ route('master.content.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                    &larr; Back to content
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('master.content.modules.store') }}" enctype="multipart/form-data"
                class="skilldna-card bg-white space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category</label>
                        <select name="content_category_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('content_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Content type</label>
                        <select name="content_type" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach (['video', 'article', 'quiz', 'interactive'] as $type)
                                <option value="{{ $type }}" {{ old('content_type') === $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Difficulty</label>
                        <select name="difficulty" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach (['beginner', 'intermediate', 'advanced'] as $level)
                                <option value="{{ $level }}" {{ old('difficulty') === $level ? 'selected' : '' }}>
                                    {{ ucfirst($level) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration (minutes)</label>
                        <input type="number" name="duration" value="{{ old('duration') }}" min="1"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Active</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Min age</label>
                        <input type="number" name="min_age" value="{{ old('min_age') }}" min="0"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Max age</label>
                        <input type="number" name="max_age" value="{{ old('max_age') }}" min="0"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Content URL (optional)</label>
                    <input type="url" name="content_url" value="{{ old('content_url') }}" placeholder="https://..."
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Thumbnail (optional)</label>
                    <input type="file" name="thumbnail" accept="image/*"
                        class="mt-1 block w-full text-sm text-gray-600">
                </div>

                @if ($interests->count() > 0)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Related interests</label>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($interests as $interest)
                                <label class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-300 text-sm">
                                    <input type="checkbox" name="interests[]" value="{{ $interest->id }}"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 mr-2">
                                    {{ $interest->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($skills->count() > 0)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Related skills</label>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($skills as $skill)
                                <label class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-300 text-sm">
                                    <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 mr-2">
                                    {{ $skill->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('master.content.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Create Module
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
