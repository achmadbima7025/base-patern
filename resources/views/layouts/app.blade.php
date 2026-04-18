<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-gray-50 font-sans antialiased">
    <div class="min-h-screen">
        @include('layouts.partials.header')

        <main class="py-8">
            @hasSection('hero')
                @yield('hero')
            @endif

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-green-50 p-4 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-lg bg-red-50 p-4 text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        @include('layouts.partials.footer')
    </div>

    @stack('scripts')
</body>

</html>