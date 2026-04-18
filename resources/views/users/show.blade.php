@extends('layouts.app')

@section('title', 'User Details')

@section('content')
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
            &larr; Back to Users
        </a>
    </div>

    <x-card title="User Details">
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <p class="mt-1 text-sm text-gray-900">{{ $user->name }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <p class="mt-1">
                    @if ($user->email_verified_at)
                        <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">
                            Verified
                        </span>
                    @else
                        <span
                            class="inline-flex rounded-full bg-yellow-100 px-2 text-xs font-semibold leading-5 text-yellow-800">
                            Pending Verification
                        </span>
                    @endif
                </p>
            </div>

            @if ($user->email_verified_at)
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Verified At</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $user->email_verified_at->format('F d, Y h:i A') }}</p>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700">Joined</label>
                <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('F d, Y h:i A') }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                <p class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('F d, Y h:i A') }}</p>
            </div>

            <div class="flex justify-end space-x-4 border-t border-gray-200 pt-6">
                @can('update', $user)
                    <x-form.button variant="primary" onclick="window.location='{{ route('users.edit', $user) }}'">
                        Edit User
                    </x-form.button>
                @endcan
                @can('delete', $user)
                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <x-form.button type="submit" variant="danger"
                            onclick="return confirm('Are you sure you want to delete this user?')">
                            Delete User
                        </x-form.button>
                    </form>
                @endcan
            </div>
        </div>
    </x-card>
@endsection