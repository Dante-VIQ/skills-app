@extends('layouts.app')

@section('title', 'New Tutor Invitation')

@section('content')
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">New Tutor Invitation</h1>
                    <p class="mt-2 text-gray-600">Generate an invitation code a tutor can use to register.</p>
                </div>
                <a href="{{ route('master.invitations.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                    &larr; Back to invitations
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

            <form method="POST" action="{{ route('master.invitations.store') }}" class="skilldna-card bg-white space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tutor's name (optional)</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email (optional)</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-gray-500">If provided, the invitation will be emailed automatically. Otherwise, share the generated code directly.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Notes (optional)</label>
                    <textarea name="notes" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Expires in (days)</label>
                    <input type="number" name="expires_in_days" value="{{ old('expires_in_days', 30) }}" min="1" max="365"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-gray-500">Defaults to one month if left unchanged.</p>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('master.invitations.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Create Invitation
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
