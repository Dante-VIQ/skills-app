@extends('layouts.app')

@section('title', 'Tutor Invitations')

@section('content')
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Tutor Invitations</h1>
                    <p class="mt-2 text-gray-600">Invite tutors to join the platform.</p>
                </div>
                <a href="{{ route('master.invitations.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    <i class="fas fa-plus mr-2"></i> New Invitation
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                    @if (session('invitation_code'))
                        <div class="mt-2">
                            Invitation code:
                            <span class="font-mono font-semibold bg-white border border-green-200 rounded px-2 py-0.5">{{ session('invitation_code') }}</span>
                        </div>
                    @endif
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
            @endif

            <div class="skilldna-card bg-white overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th class="py-2 pr-4">Code</th>
                            <th class="py-2 pr-4">Name / Email</th>
                            <th class="py-2 pr-4">Created By</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2 pr-4">Expires</th>
                            <th class="py-2 pr-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($invitations as $invitation)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-gray-900">{{ $invitation->code }}</td>
                                <td class="py-3 pr-4 text-gray-700">
                                    {{ $invitation->name ?? '—' }}
                                    @if ($invitation->email)
                                        <div class="text-xs text-gray-500">{{ $invitation->email }}</div>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 text-gray-700">
                                    {{ $invitation->creator?->first_name }} {{ $invitation->creator?->last_name }}
                                </td>
                                <td class="py-3 pr-4">
                                    @if ($invitation->used)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Used by {{ $invitation->user?->first_name }}
                                        </span>
                                    @elseif ($invitation->expires_at && $invitation->expires_at->isPast())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Expired</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Pending</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 text-gray-500">
                                    {{ $invitation->expires_at?->format('M d, Y') ?? '—' }}
                                </td>
                                <td class="py-3 pr-4 text-right whitespace-nowrap">
                                    @if (! $invitation->used && $invitation->email)
                                        <form action="{{ route('master.invitations.resend', $invitation) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-indigo-600 hover:text-indigo-800 mr-3">Resend</button>
                                        </form>
                                    @endif
                                    @if (! $invitation->used)
                                        <form action="{{ route('master.invitations.destroy', $invitation) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Delete this invitation?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">No invitations yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $invitations->links() }}
            </div>
        </div>
    </div>
@endsection
