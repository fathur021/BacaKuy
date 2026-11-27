@php
    $routeName = request()->route()?->getName() ?? '';

    $pageTitles = [
        'dashboard' => ['Overview', 'Utama'],
        'posts.index' => ['Artikel', 'Publikasi'],
        'posts.create' => ['Tulis Artikel', 'Publikasi'],
        'posts.edit' => ['Sunting Artikel', 'Publikasi'],
        'posts.show' => ['Pratinjau Artikel', 'Publikasi'],
        'reviews.index' => ['Review Redaksi', 'Utama'],
        'categories.index' => ['Kategori', 'Publikasi'],
        'categories.create' => ['Tambah Kategori', 'Publikasi'],
        'categories.edit' => ['Sunting Kategori', 'Publikasi'],
        'cms.tags' => ['Tagar', 'Publikasi'],
        'cms.media' => ['Pustaka Media', 'Publikasi'],
        'cms.comments' => ['Komentar', 'Interaksi & Tim'],
        'cms.analytics' => ['Analisis Trafik', 'Interaksi & Tim'],
        'cms.team' => ['Manajemen Tim', 'Interaksi & Tim'],
        'cms.pages' => ['Halaman Statis', 'Sistem'],
        'cms.settings' => ['Pengaturan Portal', 'Sistem'],
        'profile.edit' => ['Profil Akun', 'Sistem'],
    ];

    [$pageTitle, $section] = $pageTitles[$routeName] ?? ['Halaman CMS', 'BacaKuy'];
@endphp

<header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-space-md border-b border-surface-variant bg-surface-container-lowest px-space-lg">
    <div class="flex min-w-0 items-center gap-space-sm text-xs">
        <span class="hidden shrink-0 items-center gap-1 font-bold uppercase tracking-widest text-secondary sm:flex">
            <span class="h-2 w-2 rounded-full bg-secondary"></span>
            Redaksi Live
        </span>
        <span class="hidden text-outline-variant sm:inline">/</span>
        <span class="hidden truncate text-on-surface-variant sm:inline">{{ $section }}</span>
        <span class="hidden text-outline-variant sm:inline">/</span>
        <h1 class="truncate font-headline text-base font-bold text-primary">{{ $pageTitle }}</h1>
    </div>

    <div class="flex shrink-0 items-center gap-space-sm">
        <form action="{{ route('search') }}" method="GET" class="hidden items-center gap-space-xs rounded bg-surface-container px-space-sm py-space-xs md:flex">
            <button type="submit" aria-label="Cari di portal">
                <span class="material-symbols-outlined text-base text-on-surface-variant">search</span>
            </button>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari arsip..." class="w-32 bg-transparent text-xs text-on-surface placeholder:text-outline focus:outline-none">
        </form>

        <a href="{{ route('posts.create') }}" class="flex items-center gap-1 rounded bg-secondary px-space-sm py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
            <span class="material-symbols-outlined text-base">add_circle</span>
            <span class="hidden lg:inline">Tulis Artikel</span>
        </a>

        <button type="button" aria-label="Notifikasi" class="flex h-8 w-8 items-center justify-center rounded text-on-surface-variant transition hover:bg-surface-container hover:text-primary">
            <span class="material-symbols-outlined text-lg">notifications</span>
        </button>

        <details class="relative">
            <summary class="flex cursor-pointer list-none items-center gap-space-xs rounded px-space-xs py-space-xs transition hover:bg-surface-container">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-[11px] font-bold text-on-primary">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span class="hidden max-w-24 truncate text-xs font-semibold text-on-surface lg:block">{{ Auth::user()->name }}</span>
                <span class="material-symbols-outlined text-sm text-on-surface-variant">expand_more</span>
            </summary>

            <div class="absolute right-0 top-full z-40 mt-1 w-52 rounded border border-surface-variant bg-surface-container-lowest p-1 shadow-lg">
                <p class="truncate px-space-sm py-space-xs text-[10px] uppercase tracking-widest text-outline">{{ Auth::user()->email }}</p>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded px-space-sm py-space-xs text-xs text-on-surface transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-base">person</span>
                    Profil Akun
                </a>
                <a href="{{ url('/') }}" class="flex items-center gap-2 rounded px-space-sm py-space-xs text-xs text-on-surface transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-base">public</span>
                    Lihat Portal
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-surface-variant pt-1">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 rounded px-space-sm py-space-xs text-left text-xs font-semibold text-secondary transition hover:bg-surface-container">
                        <span class="material-symbols-outlined text-base">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </details>
    </div>
</header>
