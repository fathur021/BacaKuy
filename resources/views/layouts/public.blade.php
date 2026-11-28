@php
    $pengaturan = fn (string $kunci) => $siteSettings->get($kunci);
    $tautan = function (string $kunci) use ($siteSettings): ?string {
        $setting = $siteSettings->get($kunci);

        if (! $setting || blank($setting->value)) {
            return null;
        }

        return str_starts_with($setting->value, 'http') ? $setting->value : url($setting->value);
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $pengaturan('site_name')?->value ?? 'BacaKuy' }} - portal berita digital dengan jurnalisme independen dan mendalam.">

    <title>{{ $title ?? ($pengaturan('site_name')?->value ?? config('app.name', 'BacaKuy')) }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background font-sans text-on-surface antialiased">
    <x-ui.toast />

    {{-- ===== HEADER ===== --}}
    <header class="fixed top-0 z-50 w-full bg-background/95 shadow-[0_1px_8px_rgba(0,0,0,0.04)] backdrop-blur-md">
        <div class="mx-auto flex h-44 max-w-[1360px] flex-col justify-between px-margin-mobile lg:px-margin">

            {{-- Meta atas --}}
            <div class="flex h-8 items-center justify-between text-[11px] uppercase tracking-wider text-on-surface-variant">
                <div class="flex items-center gap-space-sm">
                    <span>Edisi Nasional</span>
                    <span>&bull;</span>
                    <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    @if ($kurs = $pengaturan('exchange_rate'))
                        <span class="hidden sm:inline">&bull;</span>
                        <span class="hidden font-semibold text-on-surface sm:inline">{{ $kurs->label }} {{ $kurs->value }}</span>
                    @endif
                </div>
                <div class="hidden items-center gap-space-md sm:flex">
                    @foreach (['e_paper_url', 'archive_url', 'newsletter_url'] as $kunci)
                        @if ($href = $tautan($kunci))
                            <a href="{{ $href }}" class="transition hover:text-on-surface">{{ $pengaturan($kunci)?->label }}</a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Brand dan akses --}}
            <div class="flex h-16 items-center justify-between gap-space-md">
                <a href="{{ url('/') }}" class="flex items-center gap-space-md">
                    <x-ui.book-logo class="h-8 w-8 text-primary" />
                    <span class="hidden flex-col md:flex">
                        <span class="font-headline text-xl font-bold leading-none tracking-tight text-primary">{{ $pengaturan('site_name')?->value ?? 'BacaKuy' }}</span>
                        <span class="mt-1 text-[10px] uppercase tracking-widest text-on-surface-variant">{{ $pengaturan('tagline')?->value ?? 'Harian Jurnalisme Independen' }}</span>
                    </span>
                </a>

                <div class="flex items-center gap-space-md">
                    <form action="{{ route('search') }}" method="GET" class="flex items-center gap-space-xs rounded bg-surface-container px-space-md py-space-xs text-xs text-on-surface-variant transition hover:bg-surface-container-high hover:text-on-surface">
                        <button type="submit" aria-label="Cari berita">
                            <span class="material-symbols-outlined text-base">search</span>
                        </button>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari Berita, Arsip, Opini..." class="hidden w-40 bg-transparent text-xs text-on-surface placeholder:text-on-surface-variant focus:outline-none sm:block">
                    </form>

                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-on-surface-variant transition hover:text-on-surface">Dashboard</a>
                        @else
                            <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-on-surface-variant transition hover:text-on-surface">Profil Saya</a>
                        @endif
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-xs font-semibold text-on-surface-variant transition hover:text-on-surface">Masuk</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded bg-secondary px-space-md py-space-xs text-xs font-bold text-on-secondary shadow-[0_1px_4px_rgba(181,36,46,0.2)] transition hover:bg-on-secondary-container">
                                Langganan / Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            {{-- Navigasi kanal --}}
            <nav class="flex h-10 items-center gap-space-lg overflow-x-auto whitespace-nowrap">
                <a href="{{ url('/') }}" class="text-[11px] font-bold uppercase tracking-wider text-secondary">Beranda</a>
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" class="text-[11px] uppercase tracking-wider text-on-surface-variant transition hover:text-on-surface">
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>

            {{-- Kilas berita --}}
            <div class="flex h-10 items-center gap-space-sm rounded bg-surface-container-low px-space-md">
                <span class="flex shrink-0 items-center gap-space-xs text-[11px] font-bold uppercase tracking-wider text-secondary">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-secondary"></span>
                    Kilas Berita:
                </span>
                @if ($kilasBerita)
                    <a href="{{ route('articles.show', $kilasBerita) }}" class="truncate text-xs text-on-surface transition hover:text-primary hover:underline">
                        {{ $kilasBerita->title }}
                    </a>
                @else
                    <p class="truncate text-xs text-on-surface">Belum ada berita terbit.</p>
                @endif
            </div>
        </div>
    </header>

    <main class="w-full bg-background pt-44">
        {{ $slot }}
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="mt-space-xl w-full bg-surface-container-low">
        <div class="mx-auto max-w-[1360px] px-margin-mobile py-space-xl lg:px-margin">
            <div class="mb-space-xl grid grid-cols-1 gap-space-lg md:grid-cols-4">
                <div>
                    <div class="mb-space-sm flex items-center gap-space-sm">
                        <x-ui.book-logo class="h-7 w-7 text-primary" />
                        <span class="font-headline text-lg font-bold text-primary">{{ $pengaturan('site_name')?->value ?? 'BacaKuy' }}</span>
                    </div>
                    <p class="mb-space-md text-xs leading-relaxed text-on-surface-variant">
                        Jurnalisme integritas, mendalam, dan presisi tinggi menyajikan dinamika politik, ekonomi, dan peradaban Indonesia kontemporer.
                    </p>
                    <span class="text-[10px] uppercase tracking-widest text-outline">Terverifikasi Dewan Pers RI</span>
                </div>

                <div>
                    <h4 class="mb-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface">Institusi Redaksi</h4>
                    <ul class="space-y-space-xs text-xs text-on-surface-variant">
                        @foreach ($staticPages->where('location', 'Institusi Redaksi') as $page)
                            <li>
                                <a href="{{ route('pages.show', $page) }}" class="transition hover:text-on-surface">{{ $page->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h4 class="mb-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface">Layanan Publik</h4>
                    <ul class="space-y-space-xs text-xs text-on-surface-variant">
                        @foreach ($staticPages->where('location', 'Layanan Publik') as $page)
                            <li>
                                <a href="{{ route('pages.show', $page) }}" class="transition hover:text-on-surface">{{ $page->title }}</a>
                            </li>
                        @endforeach
                        <li><a href="{{ url('/#artikel') }}" class="transition hover:text-on-surface">Arsip Berita &amp; Indeks</a></li>
                        @if ($href = $tautan('rss_url'))
                            <li>
                                <a href="{{ $href }}" class="transition hover:text-on-surface">{{ $pengaturan('rss_url')?->label }}</a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div>
                    <h4 class="mb-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface">Legalitas &amp; Hak Cipta</h4>
                    <ul class="space-y-space-xs text-xs text-on-surface-variant">
                        @foreach ($staticPages->where('location', 'Legalitas') as $page)
                            <li>
                                <a href="{{ route('pages.show', $page) }}" class="transition hover:text-on-surface">{{ $page->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-space-sm border-t border-surface-variant pt-space-lg text-[11px] text-on-surface-variant sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} PT BacaKuy Nusantara Media. Hak Cipta Dilindungi Undang-Undang.</p>
                <p>Diterbitkan dari Jakarta &bull; Kantor Berita Siber Independen</p>
            </div>
        </div>
    </footer>
</body>
</html>
