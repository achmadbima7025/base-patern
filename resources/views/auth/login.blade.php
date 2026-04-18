@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div>
        <h2 class="text-center text-2xl font-bold text-gray-900">
            Sign in to your account
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Or
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                create a new account
            </a>
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
        @csrf

        <div class="space-y-4">
            <x-form.input type="email" name="email" label="Email Address" :error="$errors->first('email')"
                placeholder="john@example.com" required autofocus />

            <x-form.input type="password" name="password" label="Password" :error="$errors->first('password')" required />
        </div>

        <div class="flex items-center justify-between">
            <x-form.checkbox name="remember" label="Remember me" :checked="old('remember')" />

            <div class="text-sm">
                <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                    Forgot your password?
                </a>
            </div>
        </div>

        <div>
            <x-form.button type="submit" variant="primary" class="w-full">
                Sign in
            </x-form.button>
        </div>
    </form>
@endsection