@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
            &larr; Back to Users
        </a>
    </div>

    <x-card title="Edit User">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <x-form.input name="name" label="Name" :value="$user->name" :error="$errors->first('name')" />

                <x-form.input type="email" name="email" label="Email" :value="$user->email"
                    :error="$errors->first('email')" />

                <div class="border-t border-gray-200 pt-6">
                    <p class="mb-4 text-sm text-gray-600">
                        Leave password fields empty to keep the current password.
                    </p>

                    <div class="space-y-6">
                        <x-form.input type="password" name="password" label="New Password"
                            :error="$errors->first('password')" hint="Must be at least 8 characters" />

                        <x-form.input type="password" name="password_confirmation" label="Confirm New Password" />
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <x-form.button type="button" variant="secondary" onclick="window.location='{{ route('users.index') }}'">
                        Cancel
                    </x-form.button>
                    <x-form.button type="submit" variant="primary">
                        Update User
                    </x-form.button>
                </div>
            </div>
        </form>
    </x-card>
@endsection