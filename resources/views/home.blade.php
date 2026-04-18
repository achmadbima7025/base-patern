@extends('layouts.app')

@section('title', 'Home')

@section('hero')
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 py-20">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-white sm:text-5xl md:text-6xl">
                Welcome to {{ config('app.name', 'Laravel') }}
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-xl text-blue-100">
                A modern Laravel application with user management system
            </p>
            <div class="mt-8 flex justify-center space-x-4">
                @auth
                    <x-form.button variant="primary" onclick="window.location='{{ route('users.index') }}'">
                        View Users
                    </x-form.button>
                @else
                    <x-form.button variant="primary" onclick="window.location='{{ route('login') }}'">
                        Sign In
                    </x-form.button>
                    <x-form.button variant="secondary" onclick="window.location='{{ route('register') }}'">
                        Get Started
                    </x-form.button>
                @endauth
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="grid gap-6 md:grid-cols-3">
        <x-card title="User Management">
            <p class="text-gray-600">
                Complete CRUD operations for managing users with validation and security.
            </p>
        </x-card>

        <x-card title="Modern UI">
            <p class="text-gray-600">
                Built with Tailwind CSS v4 for a clean and responsive design.
            </p>
        </x-card>

        <x-card title="Best Practices">
            <p class="text-gray-600">
                Following Laravel best practices with service layer architecture.
            </p>
        </x-card>
    </div>
@endsection