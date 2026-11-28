<x-layouts.public-layout :title="$user->name . ' — Penulis BacaKuy'">

    @php
        $fallbackImages = [
            'https://lh3.googleusercontent.com/aida-public/AB6AXuCMoH0aTOxnqEXuRjuph2avQ2X3ywRipXelfYy21WCx0k7TquJ6fcLx6sqouUcw899YQOpwsSQKUQWbSlj4i8pOmBqIC6Zvk-CAAgZ2L-tWBh70f1iYZCPMnYEQDgy6pFFXO_VZSqyDkMMERvlyPfEkGWxakyluUQB3pp0LNCxAYcLDpn64gFM7FqYD4tgb3gMjgXLjL56FTri5FPM8QVhNwMHdg_EDnb9WPsUTl7X8',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuDD_lF4Q5QGbFUigvma9iviehO7bVYnMzq85JX9-sr4Q-Z1ICBOX9t_q_tvWXKLUEv6JpDPi7k72KY_n60x27sekl4UR8tL0Ve1CHMTIL4Onh5-5J8XFUhrAHWJ6iFR4FixqcrLMZg2O3MQou18dCazd8ql8RzfVQOiEQkyPLyNBuxL9PIeJCO-GJDP-KaOnFidLY5iqSny7ACJ2iBai_fTv66712MeWrpKcKGl4BQ7',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuDHx_Bj9mjzRLoK932XyMEXoAsapfdVGY2nTp0yc32mNyTOS4lQ5cbuKm5ShZUGlOb0niubCtGqZkRz-nPPSMU0hAzXe2sURWdKABsUpA01tOwjv6p-mrvAFh6aSyLvw-myRQheMGzs-nSFV60lCEgOUfb6ZRxvud4ufIqzPGk0z-a4Nb4Uu30Y0bj23L953HGy3u1VIBIhh3pUxIlZfWtBCSRFpFI1uGMrHMNpk-yU',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuCOZVi6x41Sca00_EODjcy9xcPr6VgKRACSE0z1I7IwgvJzlk8HjM0y9U5TjpHURbvmGRozhm9G23pKQRq2ychYB1htYdqQA7Lawl4c-dxamChQ_rBcpJkseSaOLq2GEa9b8PtuMWHOAYE6ehdPWy_-w-YYkOzpi6fnYRZGlnlXri2KZrMEgDmZVOqZSPlO0Mg0qoZ9oGfW1LlCGIz1aK_JAGxixrS5wg1Td550Top1',
        ];

        $coverUrl = fn ($post, int $index = 0): string => $post->image
            ? asset('storage/' . $post->image)
            : $fallbackImages[$index % count($fallbackImages)];
    @endphp

    <section class="mx-auto w-full max-w-[1360px] px-margin-mobile py-space-xl lg:px-margin">
        <a href="{{ url('/') }}" class="text-[11px] font-bold uppercase tracking-wider text-secondary transition hover:underline">
            &larr; Kembali ke Beranda
        </a>

        <div class="mt-space-md grid grid-cols-1 items-start gap-space-lg rounded bg-surface-container-low p-space-lg shadow-sm lg:grid-cols-12">
            <div class="lg:col-span-8">
                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Profil Penulis</span>
                <h1 class="mt-space-xs font-headline text-4xl leading-tight text-primary sm:text-5xl">{{ $user->name }}</h1>
                <p class="mt-space-sm text-sm text-on-surface-variant">{{ $user->email }}</p>
                <p class="mt-space-md max-w-2xl text-sm leading-relaxed text-on-surface">
                    Penulis BacaKuy. Kumpulan laporan dan esai dari rubrik yang dikelola oleh {{ $user->name }}.
                </p>
            </div>
            <div class="flex items-end justify-between gap-space-md border-t border-surface-variant pt-space-md lg:col-span-4 lg:flex-col lg:items-end lg:border-l lg:border-t-0 lg:pl-space-lg lg:pt-0">
                <span class="flex h-16 w-16 items-center justify-center rounded bg-primary font-headline text-2xl font-bold text-on-primary">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <div class="text-right">
                    <span class="block font-headline text-3xl font-bold text-secondary">{{ $posts->total() }}</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-outline">Artikel Terbit</span>
                </div>
            </div>
        </div>

        <div class="mt-space-xl grid grid-cols-1 items-start gap-space-xl lg:grid-cols-12">
            <div class="lg:col-span-9">
                <div class="mb-space-md flex items-center justify-between border-b border-surface-variant pb-space-xs">
                    <h2 class="flex items-center gap-space-xs font-headline text-xl font-bold text-primary">
                        <span class="h-2.5 w-2.5 bg-secondary"></span>
                        Tulisan Terbaru
                    </h2>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-outline">Arsip Publik</span>
                </div>

                @forelse ($posts as $index => $post)
                    @if ($loop->first)
                        <div class="grid grid-cols-1 gap-space-lg sm:grid-cols-2 xl:grid-cols-3">
                    @endif
                    <article class="group flex flex-col overflow-hidden rounded bg-surface-container-lowest shadow-sm transition hover:-translate-y-1 hover:shadow">
                        <a href="{{ route('articles.show', $post) }}">
                            <img src="{{ $coverUrl($post, $index) }}" alt="{{ $post->title }}" class="h-36 w-full object-cover transition duration-300 group-hover:scale-105">
                        </a>
                        <div class="flex flex-1 flex-col p-space-md">
                            <div class="mb-space-xs flex items-center gap-space-xs">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">
                                    {{ $post->category?->name ?? 'Berita' }}
                                </span>
                                <span class="text-[10px] text-outline">
                                    {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                                </span>
                            </div>
                            <h3 class="font-headline text-base font-bold leading-snug text-primary transition group-hover:text-secondary">
                                <a href="{{ route('articles.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-space-sm line-clamp-3 flex-1 text-xs leading-relaxed text-on-surface-variant">
                                {{ Str::limit(strip_tags($post->content), 140) }}
                            </p>
                            <a href="{{ route('articles.show', $post) }}" class="mt-space-md flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-secondary hover:underline">
                                Baca artikel <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                    @if ($loop->last)
                        </div>
                    @endif
                @empty
                    <div class="rounded border border-dashed border-surface-variant bg-surface-container-low p-12 text-center">
                        <p class="font-headline text-xl font-bold text-primary">Belum ada artikel terbit</p>
                        <p class="mt-space-xs text-sm text-on-surface-variant">
                            Tulisan dari penulis ini akan muncul setelah statusnya menjadi publish.
                        </p>
                    </div>
                @endforelse

                @if ($posts->hasPages())
                    <div class="mt-space-xl flex justify-center text-xs [&_.bg-indigo-50]:bg-surface-container! [&_.bg-white]:bg-surface-container-lowest! [&_.border-gray-300]:border-surface-variant! [&_.border-indigo-500]:border-secondary! [&_.text-gray-500]:text-on-surface-variant! [&_.text-gray-700]:text-on-surface! [&_.text-indigo-600]:text-secondary! [&_a]:rounded [&_a]:px-space-xs [&_a]:py-space-xs [&_a]:text-[11px] [&_a]:font-bold [&_a]:uppercase [&_a]:tracking-wider [&_a]:text-on-surface-variant [&_a:hover]:text-secondary">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-3">
                <div class="rounded bg-surface-container-low p-space-md shadow-sm">
                    <div class="mb-space-md flex items-center justify-between border-b border-surface-variant pb-space-xs">
                        <h2 class="font-headline text-lg font-bold text-primary">Penulis Lain</h2>
                        <span class="material-symbols-outlined text-lg text-secondary">group</span>
                    </div>
                    <ul class="space-y-space-sm">
                        @forelse ($otherAuthors as $author)
                            <li>
                                <a href="{{ route('authors.show', $author) }}" class="group flex items-center gap-space-sm rounded p-space-xs transition hover:bg-surface-container">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-primary-container font-headline text-xs font-bold text-on-primary">
                                        {{ strtoupper(substr($author->name, 0, 1)) }}
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-xs font-bold text-primary group-hover:text-secondary">{{ $author->name }}</span>
                                        <span class="block text-[10px] text-outline">Lihat tulisan</span>
                                    </span>
                                    <span class="material-symbols-outlined text-sm text-outline">arrow_forward</span>
                                </a>
                            </li>
                        @empty
                            <li class="text-xs text-on-surface-variant">Belum ada penulis lain untuk ditampilkan.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="mt-space-lg rounded bg-primary p-space-md shadow-md text-on-primary">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-secondary-container">BacaKuy</span>
                    <p class="mt-space-xs font-headline text-base font-bold leading-snug">
                        Jurnalisme independen yang lahir dari kerja banyak penulis.
                    </p>
                </div>
            </aside>
        </div>
    </section>

</x-layouts.public-layout>
