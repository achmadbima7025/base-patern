@extends('layouts.app')

@section('title', 'Create User')

@section('content')
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
            &larr; Back to Users
        </a>
    </div>

    <x-card title="Create New User">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div class="space-y-6">
                <x-form.input name="name" label="Name" :error="$errors->first('name')" placeholder="Enter full name"
                    required />

                <x-form.input type="email" name="email" label="Email" :error="$errors->first('email')"
                    placeholder="user@example.com" required />

                <x-form.input type="password" name="password" label="Password" :error="$errors->first('password')"
                    hint="Must be at least 8 characters" required />

                <x-form.input type="password" name="password_confirmation" label="Confirm Password" required />

                <div class="flex justify-end space-x-4">
                    <x-form.button type="button" variant="secondary" onclick="window.location='{{ route('users.index') }}'">
                        Cancel
                    </x-form.button>
                    <x-form.button type="submit" variant="primary">
                        Create User
                    </x-form.button>
                </div>
            </div>
        </form>
    </x-card>
@endsection