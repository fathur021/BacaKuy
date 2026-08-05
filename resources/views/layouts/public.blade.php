<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'BacaKuy') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">

    {{-- ===== NAVBAR ===== --}}
    <header class="sticky top-0 z-50 border-b border-gray-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <x-book-logo class="h-7 w-7 text-indigo-600" />
                <span class="text-xl font-medium tracking-wider">Baca<span class="font-extrabold text-indigo-600">Kuy</span></span>
            </a>

            <nav class="hidden items-center gap-6 md:flex">
                <a href="{{ url('/#beranda') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Beranda</a>
                <a href="{{ url('/#artikel') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Artikel</a>
                <a href="{{ url('/#kategori') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Kategori</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                        Dashboard
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Log in</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="border-t border-gray-800 bg-gray-950">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <x-book-logo class="h-7 w-7 text-indigo-400" />
                    <span class="text-xl font-medium tracking-wider text-white">Baca<span class="font-extrabold text-indigo-400">Kuy</span></span>
                </a>

                <nav class="flex items-center gap-6">
                    <a href="{{ url('/#beranda') }}" class="text-sm text-gray-400 transition hover:text-white">Beranda</a>
                    <a href="{{ url('/#artikel') }}" class="text-sm text-gray-400 transition hover:text-white">Artikel</a>
                    <a href="{{ url('/#kategori') }}" class="text-sm text-gray-400 transition hover:text-white">Kategori</a>
                </nav>
            </div>

            <div class="mt-8 border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} {{ config('app.name', 'BacaKuy') }}. Dibuat dengan Laravel.
            </div>
        </div>
    </footer>
</body>
</html>
