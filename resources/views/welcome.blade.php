<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="mulionode - Platform blog sederhana untuk menulis dan berbagi artikel.">

    <title>{{ config('app.name', 'mulionode') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">

    {{-- ===== NAVBAR ===== --}}
    <header class="sticky top-0 z-50 border-b border-gray-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <svg class="h-7 w-7 text-indigo-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M19.875 6.27a2.225 2.225 0 0 1 1.125 1.948v7.284c0 .809 -.443 1.555 -1.158 1.948l-6.75 4.27a2.269 2.269 0 0 1 -2.184 0l-6.75 -4.27a2.225 2.225 0 0 1 -1.158 -1.948v-7.285c0 -.809 .443 -1.554 1.158 -1.947l6.75 -3.98a2.33 2.33 0 0 1 2.25 0l6.75 3.98h-.033" />
                    <path d="M9 16v-8l3 5l3 -5v8" />
                </svg>
                <span class="text-xl font-medium tracking-wider">mulio<span class="font-extrabold text-indigo-600">node</span></span>
            </a>

            <nav class="hidden items-center gap-6 md:flex">
                <a href="#beranda" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Beranda</a>
                <a href="#artikel" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Artikel</a>
                <a href="#kategori" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Kategori</a>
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

    {{-- ===== HERO ===== --}}
    <section id="beranda" class="relative overflow-hidden bg-gray-900">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-indigo-600/30 blur-3xl"></div>
            <div class="absolute -right-24 top-24 h-80 w-80 rounded-full bg-indigo-400/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-indigo-400/30 bg-indigo-500/10 px-3 py-1 text-sm font-medium text-indigo-300">
                    Platform Blog Sederhana
                </span>

                <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Tulis, Kelola, dan Bagikan <span class="text-indigo-400">Ide Kamu</span>
                </h1>

                <p class="mt-6 text-lg leading-relaxed text-gray-300">
                    mulionode membantu kamu menulis artikel dengan rapi, mengelompokkannya ke dalam kategori,
                    dan mempublikasikannya dalam hitungan detik. Cukup daftar dan mulai menulis.
                </p>

                <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-lg transition hover:bg-indigo-500">
                            Buka Dashboard
                        </a>
                        <a href="{{ route('posts.create') }}" class="rounded-md border border-gray-600 px-6 py-3 text-base font-semibold text-white transition hover:bg-gray-800">
                            Tulis Artikel
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-lg transition hover:bg-indigo-500">
                                Mulai Menulis Gratis
                            </a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="rounded-md border border-gray-600 px-6 py-3 text-base font-semibold text-white transition hover:bg-gray-800">
                                Log in
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="mx-auto mt-16 grid max-w-4xl grid-cols-1 gap-6 sm:grid-cols-3">
                <div class="rounded-lg border border-gray-700 bg-gray-800/60 p-6 text-center">
                    <p class="text-3xl font-extrabold text-indigo-400">{{ $posts->count() }}</p>
                    <p class="mt-1 text-sm text-gray-400">Artikel Terbit</p>
                </div>
                <div class="rounded-lg border border-gray-700 bg-gray-800/60 p-6 text-center">
                    <p class="text-3xl font-extrabold text-indigo-400">{{ $categories->count() }}</p>
                    <p class="mt-1 text-sm text-gray-400">Kategori</p>
                </div>
                <div class="rounded-lg border border-gray-700 bg-gray-800/60 p-6 text-center">
                    <p class="text-3xl font-extrabold text-indigo-400">100%</p>
                    <p class="mt-1 text-sm text-gray-400">Gratis Selamanya</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== ARTIKEL TERBARU ===== --}}
    <section id="artikel" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">Artikel Terbaru</h2>
                <p class="mt-2 text-gray-600">Tulisan terbaik yang baru saja dipublikasikan.</p>
            </div>
            <a href="{{ url('/#artikel') }}" class="hidden shrink-0 text-sm font-semibold text-indigo-600 hover:text-indigo-500 sm:block">
                Lihat semua &rarr;
            </a>
        </div>

        @if ($posts->isEmpty())
            <div class="mt-12 rounded-lg border border-dashed border-gray-300 bg-white p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                <p class="mt-4 text-lg font-semibold text-gray-900">Belum ada artikel terbit</p>
                <p class="mt-1 text-sm text-gray-500">Tunggu artikel pertama dari tim kami. Sementara itu, daftar dan jadi penulis pertama!</p>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="mt-6 inline-block rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                        Daftar Sekarang
                    </a>
                @endif
            </div>
        @else
            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="group flex flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="h-48 overflow-hidden bg-gray-100">
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-600 to-indigo-900">
                                    <svg class="h-12 w-12 text-indigo-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-center gap-3 text-xs text-gray-500">
                                @if ($post->category)
                                    <span class="rounded-full bg-indigo-100 px-2.5 py-1 font-semibold text-indigo-700">{{ $post->category->name }}</span>
                                @endif
                                <span>{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</span>
                            </div>

                            <h3 class="mt-3 text-lg font-bold leading-snug text-gray-900 group-hover:text-indigo-600">
                                {{ $post->title }}
                            </h3>

                            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-600">
                                {{ Str::limit(strip_tags($post->content), 150) }}
                            </p>

                            <a href="{{ route('posts.show', $post) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                                Baca selengkapnya
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ===== KATEGORI ===== --}}
    <section id="kategori" class="border-y border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">Jelajahi Kategori</h2>
                <p class="mt-2 text-gray-600">Temukan artikel sesuai topik favoritmu.</p>
            </div>

            @if ($categories->isEmpty())
                <p class="mt-12 text-center text-gray-500">Belum ada kategori. Kategori akan muncul setelah admin membuatnya.</p>
            @else
                <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categories as $category)
                        <a href="{{ route('categories.show', $category) }}" class="group flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-6 transition hover:border-indigo-300 hover:bg-indigo-50">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-indigo-600">{{ $category->name }}</h3>
                                <p class="mt-1 text-sm text-gray-500">{{ $category->posts_count }} artikel</p>
                            </div>
                            <span class="text-2xl text-gray-300 transition group-hover:text-indigo-500">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    @guest
        <section class="bg-gray-900">
            <div class="mx-auto max-w-7xl px-4 py-20 text-center sm:px-6 lg:px-8">
                <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Siap Menjadi Penulis?</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-gray-300">
                    Bergabung sekarang dan mulai bagikan tulisanmu kepada dunia.
                </p>
                <div class="mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-lg transition hover:bg-indigo-500">
                            Buat Akun Gratis
                        </a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="rounded-md border border-gray-600 px-6 py-3 text-base font-semibold text-white transition hover:bg-gray-800">
                            Log in
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endguest

    {{-- ===== FOOTER ===== --}}
    <footer class="border-t border-gray-800 bg-gray-950">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <svg class="h-7 w-7 text-indigo-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M19.875 6.27a2.225 2.225 0 0 1 1.125 1.948v7.284c0 .809 -.443 1.555 -1.158 1.948l-6.75 4.27a2.269 2.269 0 0 1 -2.184 0l-6.75 -4.27a2.225 2.225 0 0 1 -1.158 -1.948v-7.285c0 -.809 .443 -1.554 1.158 -1.947l6.75 -3.98a2.33 2.33 0 0 1 2.25 0l6.75 3.98h-.033" />
                        <path d="M9 16v-8l3 5l3 -5v8" />
                    </svg>
                    <span class="text-xl font-medium tracking-wider text-white">mulio<span class="font-extrabold text-indigo-400">node</span></span>
                </a>

                <nav class="flex items-center gap-6">
                    <a href="#beranda" class="text-sm text-gray-400 transition hover:text-white">Beranda</a>
                    <a href="#artikel" class="text-sm text-gray-400 transition hover:text-white">Artikel</a>
                    <a href="#kategori" class="text-sm text-gray-400 transition hover:text-white">Kategori</a>
                </nav>
            </div>

            <div class="mt-8 border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} {{ config('app.name', 'mulionode') }}. Dibuat dengan Laravel.
            </div>
        </div>
    </footer>
</body>
</html>
