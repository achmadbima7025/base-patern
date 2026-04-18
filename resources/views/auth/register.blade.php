@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <div>
        <h2 class="text-center text-2xl font-bold text-gray-900">
            Create your account
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500">
                Sign in
            </a>
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-6">
        @csrf

        <div class="space-y-4">
            <x-form.input name="name" label="Full Name" :error="$errors->first('name')" placeholder="John Doe" required
                autofocus />

            <x-form.input type="email" name="email" label="Email Address" :error="$errors->first('email')"
                placeholder="john@example.com" required />

            <x-form.input type="password" name="password" label="Password" :error="$errors->first('password')"
                hint="Must be at least 8 characters" required />

            <x-form.input type="password" name="password_confirmation" label="Confirm Password" required />
        </div>

        <div>
            <p class="text-xs text-gray-600">
                By creating an account, you agree to our Terms of Service and Privacy Policy.
            </p>
        </div>

        <div>
            <x-form.button type="submit" variant="primary" class="w-full">
                Create Account
            </x-form.button>
        </div>
    </form>
@endsection