<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Akses Redaksi' }} — {{ config('app.name', 'BacaKuy') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-on-surface antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        {{-- Panel editorial --}}
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-primary p-space-xl text-on-primary lg:flex">
            <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full border border-primary-container"></div>
            <div class="absolute -bottom-24 -left-16 h-64 w-64 rounded-full border border-primary-container"></div>

            <div class="relative flex items-center gap-space-sm">
                <x-ui.book-logo class="h-9 w-9 text-on-primary" />
                <span class="font-headline text-xl font-bold">Baca<span class="text-secondary-container">Kuy</span></span>
            </div>

            <div class="relative max-w-md">
                <span class="text-[11px] font-bold uppercase tracking-[0.25em] text-secondary-container">Harian Jurnalisme Independen</span>
                <h1 class="mt-space-md font-headline text-4xl leading-tight sm:text-5xl">
                    Cerita yang terbaca, bukan sekadar tayang.
                </h1>
                <p class="mt-space-md text-sm leading-relaxed text-on-primary-container">
                    Kelola publikasi, tinjau draf redaksi, dan sahkan laporan sebelum sampai ke pembaca.
                </p>
                <div class="mt-space-xl flex gap-space-lg border-t border-primary-container pt-space-md text-[11px] uppercase tracking-wider text-on-primary-container">
                    <span>Redaksi CMS v2.4</span>
                    <span>&bull;</span>
                    <span>Terhubung</span>
                </div>
            </div>

            <p class="relative text-[10px] uppercase tracking-widest text-on-primary-container">
                &copy; {{ date('Y') }} PT BacaKuy Nusantara Media
            </p>
        </aside>

        {{-- Panel form --}}
        <main class="flex flex-col items-center justify-center px-margin-mobile py-space-xl lg:px-margin">
            <div class="mb-space-lg flex items-center gap-space-sm lg:hidden">
                <x-ui.book-logo class="h-8 w-8 text-primary" />
                <span class="font-headline text-lg font-bold text-primary">BacaKuy</span>
            </div>

            <div class="w-full max-w-md rounded border border-surface-variant bg-surface-container-lowest p-space-lg shadow-sm sm:p-space-xl">
                {{ $slot }}
            </div>

            <a href="{{ url('/') }}" class="mt-space-md flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:text-secondary">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Kembali ke portal
            </a>
        </main>
    </div>
</body>
</html>
