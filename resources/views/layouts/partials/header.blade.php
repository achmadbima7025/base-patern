<header class="bg-white shadow">
    <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-gray-900">
                    {{ config('app.name', 'Laravel') }}
                </a>

                <div class="ml-10 hidden space-x-8 md:flex">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-gray-900">
                        Home
                    </a>
                    <a href="{{ route('users.index') }}" class="text-gray-700 hover:text-gray-900">
                        Users
                    </a>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-sm text-gray-700">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-700 hover:text-gray-900">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-gray-900">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>
</header>