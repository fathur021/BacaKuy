<header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-6 shadow-sm">
    <h1 class="text-lg font-semibold text-gray-800">
        {{ $title ?? 'Dashboard' }}
    </h1>

    <div class="flex items-center gap-4">
        @auth
            <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-md bg-red-500 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-red-600">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Log in</a>
            <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                Register
            </a>
        @endauth
    </div>
</header>
