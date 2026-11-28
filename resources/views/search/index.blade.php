<x-layouts.public-layout :title="'Pencarian — BacaKuy'" :categories="$categories">

    @php
        $fallbackImages = [
            'https://lh3.googleusercontent.com/aida-public/AB6AXuCMoH0aTOxnqEXuRjuph2avQ2X3ywRipXelfYy21WCx0k7TquJ6fcLx6sqouUcw899YQOpwsSQKUQWbSlj4i8pOmBqIC6Zvk-CAAgZ2L-tWBh70f1iYZCPMnYEQDgy6pFFXO_VZSqyDkMMERvlyPfEkGWxakyluUQB3pp0LNCxAYcLDpn64gFM7FqYD4tgb3gMjgXLjL56FTri5FPM8QVhNwMHdg_EDnb9WPsUTl7X8',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuDD_lF4Q5QGbFUigvma9iviehO7bVYnMzq85JX9-sr4Q-Z1ICBOX9t_q_tvWXKLUEv6JpDPi7k72KY_n60x27sekl4UR8tL0Ve1CHMTIL4Onh5-5J8XFUhrAHWJ6iFR4FixqcrLMZg2O3MQou18dCazd8ql8RzfVQOiEQkyPLyNBuxL9PIeJCO-GJDP-KaOnFidLY5iqSny7ACJ2iBai_fTv66712MeWrpKcKGl4BQ7',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuDHx_Bj9mjzRLoK932XyMEXoAsapfdVGY2nTp0yc32mNyTOS4lQ5cbuKm5ShZUGlOb0niubCtGqZkRz-nPPSMU0hAzXe2sURWdKABsUpA01tOwjv6p-mrvAFh6aSyLvw-myRQheMGzs-nSFV60lCEgOUfb6ZRxvud4ufIqzPGk0z-a4Nb4Uu30Y0bj23L953HGy3u1VIBIhh3pUxIlZfWtBCSRFpFI1uGMrHMNpk-yU',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuCOZVi6x41Sca00_EODjcy9xcPr6VgKRACSE0z1I7IwgvJzlk8HjM0y9U5TjpHURbvmGRozhm9G23pKQRq2ychYB1htYdqQA7Lawl4c-dxamChQ_rBcpJkseSaOLq2GEa9b8PtuMWHOAYE6ehdPWy_-w-YYkOzpi6fnYRZGlnlXri2KZrMEgDmZVOqZSPlO0Mg0qoZ9oGfW1LlCGIz1aK_JAGxixrS5wg1Td550Top1',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuB7arqmyWA6sPGU268v3g-bA9u2s_jMUajDndCi65g3pks8YHTPxiRwY__90TfvpiofkJBE3FPjOoodx_8Z5BQ47nB_MtnLIaRj-zg1JYxbiF2hlpicjbfTg7ocFrnRB0AU7XqP_xV7ye1-pNiMRV6POorfA4WldUrW0oS6dDv77LKbKzuZWABWoJD5K7WOHf-lqRkRwrPPH2X1pPouQ9rorQ9oPD0o5tCr4AoEQ3Ya',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuAJ21sBhsuRS6X8MchXSELwb-icp2lCYJHwcMGCFGnSGNTqNzbw2SWzHLAVxjT45Ff2_xFWmrj64lOcQHJnhgJr3CNW8s9_C15RJl8pgB5tRMVXi1bn-2lPhl4qa6QnozUC1BmPCZ7jiC5yQhnbKPmP5uqdUqetAYOiJexhhNmkIB25HErN0lhA_eUCE7vgOEu1LpPjsWSYLIzH-ijoYIayohqc9CwAOWKSlc1mpNeW',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuAInzD21FpI7FamSq_3RhU_G5rv6QWIXzRFqRxA5U35vOboxOzZ2x3hXiux6_9sMY0LJz3ewXpquEhGErfxLav_3uubpkNdyp1C3QPX1z0hk4cMT1rIs06016f6iaQ1Zw41aj2GHRY1sRCUDhMgFDKo_Amxeylp8ARpJJpGFZRfNE-UbaIms8OUsi-qD_vjCaSV2dnOGT-f-2BpqIyyCT4D6p-z6xZEWHSdiOYA7ePI',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuDvtTJ9Rm7krI_WqxljxtDMeAI7SQvlDWp8ebO8rvvVlBFZ60qjaRysrQpV7AhHrKfiZJ4shAPc8eMaarjS9lQO6_NeiITP9nSSZY1OscVm7OvKp76Ef0w3xg6VwQ1wownmYIUZ4O_U29zQnwP_K-RYXNtKgib2BwZFd8K9iqMEHY9cRfKjGx36lVjqWNvTgv5hsQhUnyn8kOpLjWA3C5ZJpSicFrN1yyGX_oEGVuJj',
        ];

        $coverUrl = fn ($post, int $index = 0): string => $post->image
            ? asset('storage/' . $post->image)
            : $fallbackImages[$index % count($fallbackImages)];
    @endphp

    <section class="mx-auto w-full max-w-[1360px] px-margin-mobile py-space-xl lg:px-margin">
        <a href="{{ url('/') }}" class="text-[11px] font-bold uppercase tracking-wider text-secondary transition hover:underline">
            &larr; Kembali ke Beranda
        </a>

        <div class="mt-space-md flex flex-col gap-space-md border-b border-surface-variant pb-space-lg lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Arsip &amp; Pencarian</span>
                <h1 class="mt-space-xs font-headline text-4xl leading-tight text-primary sm:text-5xl">
                    @if ($keyword !== '')
                        Hasil untuk <span class="italic text-secondary">{{ $keyword }}</span>
                    @else
                        Telusuri Arsip Berita
                    @endif
                </h1>
                <p class="mt-space-sm max-w-2xl text-sm leading-relaxed text-on-surface-variant">
                    Cari laporan, opini, dan analisis dari seluruh kanal BacaKuy berdasarkan judul maupun isi tulisan.
                </p>
            </div>
            <span class="shrink-0 text-[11px] font-bold uppercase tracking-wider text-outline">
                {{ $posts->total() }} Artikel Ditemukan
            </span>
        </div>

        <form action="{{ route('search') }}" method="GET" class="mt-space-lg flex flex-col gap-space-sm rounded bg-surface-container-low p-space-md shadow-sm sm:flex-row sm:items-center">
            <label for="search-query" class="sr-only">Kata kunci pencarian</label>
            <span class="material-symbols-outlined hidden text-xl text-secondary sm:block">search</span>
            <input id="search-query" type="search" name="q" value="{{ $keyword }}" placeholder="Cari judul atau isi artikel..." class="block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-space-sm text-sm text-on-surface placeholder:text-outline focus:border-secondary focus:ring-secondary">
            <button type="submit" class="shrink-0 rounded bg-secondary px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-on-secondary-container">
                Cari Berita
            </button>
        </form>

        <div class="mt-space-md flex flex-wrap items-center gap-space-xs">
            <span class="mr-space-xs text-[10px] font-bold uppercase tracking-wider text-outline">Jelajahi kanal:</span>
            @forelse ($categories->take(8) as $category)
                <a href="{{ route('categories.show', $category) }}" class="rounded bg-surface-container px-2.5 py-1 text-[11px] text-on-surface-variant transition hover:bg-primary hover:text-on-primary">
                    {{ $category->name }}
                </a>
            @empty
                <span class="text-[11px] text-on-surface-variant">Kanal akan muncul setelah dibuat dari dashboard.</span>
            @endforelse
        </div>

        <div class="mt-space-xl grid grid-cols-1 gap-space-lg lg:grid-cols-2">
            @forelse ($posts as $index => $post)
                <article class="group flex gap-space-md rounded bg-surface-container-lowest p-space-md shadow-sm transition hover:shadow">
                    <a href="{{ route('articles.show', $post) }}" class="shrink-0">
                        <img src="{{ $coverUrl($post, $index) }}" alt="{{ $post->title }}" class="h-28 w-24 rounded object-cover shadow-sm sm:w-32">
                    </a>
                    <div class="min-w-0">
                        <div class="mb-space-xs flex flex-wrap items-center gap-space-xs">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">
                                {{ $post->category?->name ?? 'Berita' }}
                            </span>
                            <span class="text-[10px] text-outline">
                                {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                            </span>
                        </div>
                        <h2 class="font-headline text-lg font-bold leading-snug text-primary transition group-hover:text-secondary">
                            <a href="{{ route('articles.show', $post) }}">{{ $post->title }}</a>
                        </h2>
                        <p class="mt-space-xs line-clamp-2 text-xs leading-relaxed text-on-surface-variant">
                            {{ Str::limit(strip_tags($post->content), 160) }}
                        </p>
                        <div class="mt-space-sm flex flex-wrap items-center gap-space-xs text-[10px] uppercase tracking-wider text-outline">
                            @if ($post->user)
                                <a href="{{ route('authors.show', $post->user) }}" class="font-semibold transition hover:text-secondary">
                                    Oleh {{ $post->user->name }}
                                </a>
                            @else
                                <span>Oleh {{ $post->user?->name ?? config('app.name', 'BacaKuy') }}</span>
                            @endif
                            <span>&bull;</span>
                            <a href="{{ route('articles.show', $post) }}" class="flex items-center gap-1 font-bold text-secondary hover:underline">
                                Baca <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded border border-dashed border-surface-variant bg-surface-container-low p-12 text-center">
                    <span class="material-symbols-outlined text-4xl text-outline">search_off</span>
                    <p class="mt-space-sm font-headline text-xl font-bold text-primary">
                        @if ($keyword !== '')
                            Tidak ada hasil untuk “{{ $keyword }}”
                        @else
                            Belum ada artikel untuk ditampilkan
                        @endif
                    </p>
                    <p class="mt-space-xs text-sm text-on-surface-variant">
                        Coba kata kunci lain atau jelajahi kanal berita di atas.
                    </p>
                </div>
            @endforelse
        </div>

        @if ($posts->hasPages())
            <div class="mt-space-xl flex justify-center text-xs [&_.bg-indigo-50]:bg-surface-container! [&_.bg-white]:bg-surface-container-lowest! [&_.border-gray-300]:border-surface-variant! [&_.border-indigo-500]:border-secondary! [&_.text-gray-500]:text-on-surface-variant! [&_.text-gray-700]:text-on-surface! [&_.text-indigo-600]:text-secondary! [&_a]:rounded [&_a]:px-space-xs [&_a]:py-space-xs [&_a]:text-[11px] [&_a]:font-bold [&_a]:uppercase [&_a]:tracking-wider [&_a]:text-on-surface-variant [&_a:hover]:text-secondary">
                {{ $posts->links() }}
            </div>
        @endif
    </section>

</x-layouts.public-layout>
