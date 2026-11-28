<x-layouts.public-layout :title="$category->name">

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
        <div class="flex flex-wrap items-center justify-between gap-space-sm">
            <a href="{{ url('/') }}" class="text-[11px] font-bold uppercase tracking-wider text-secondary transition hover:underline">
                &larr; Kembali ke Beranda
            </a>
            <span class="text-[11px] font-bold uppercase tracking-widest text-outline">Arsip Kanal</span>
        </div>

        <div class="mt-space-md flex flex-col gap-space-md border-b border-surface-variant pb-space-lg sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Kanal Berita</span>
                <h1 class="mt-space-xs font-headline text-4xl leading-tight text-primary sm:text-5xl">{{ $category->name }}</h1>
                <p class="mt-space-sm text-sm text-on-surface-variant">
                    {{ $posts->count() }} artikel terbit dalam kanal ini.
                </p>
            </div>
            <div class="h-1 w-24 bg-primary"></div>
        </div>

        @if ($posts->isEmpty())
            <div class="mt-space-lg rounded border border-dashed border-surface-variant bg-surface-container-low p-12 text-center">
                <span class="material-symbols-outlined text-4xl text-outline">article</span>
                <p class="mt-space-sm font-headline text-xl font-bold text-primary">Belum ada artikel di kategori ini</p>
                <p class="mt-space-xs text-sm text-on-surface-variant">
                    Tulisan terbaru dari tim redaksi akan muncul di sini setelah dipublikasikan.
                </p>
            </div>
        @else
            <div class="mt-space-lg grid grid-cols-1 gap-space-lg sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $index => $post)
                    <a href="{{ route('articles.show', $post) }}" class="group flex flex-col overflow-hidden rounded bg-surface-container-lowest shadow-sm transition hover:-translate-y-1 hover:shadow">
                        <div class="h-40 overflow-hidden bg-surface-container">
                            <img src="{{ $coverUrl($post, $index) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        </div>

                        <div class="flex flex-1 flex-col p-space-md">
                            <div class="mb-space-xs flex flex-wrap items-center gap-space-xs">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">{{ $category->name }}</span>
                                <span class="text-[10px] text-outline">
                                    {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                                </span>
                            </div>
                            <h2 class="font-headline text-lg font-bold leading-snug text-primary transition group-hover:text-secondary">
                                {{ $post->title }}
                            </h2>
                            <p class="mt-space-sm line-clamp-3 flex-1 text-xs leading-relaxed text-on-surface-variant">
                                {{ Str::limit(strip_tags($post->content), 150) }}
                            </p>
                            <div class="mt-space-md flex items-center justify-between border-t border-surface-variant pt-space-xs">
                                <span class="truncate text-[10px] uppercase tracking-wider text-outline">
                                    {{ $post->user?->name ?? config('app.name', 'BacaKuy') }}
                                </span>
                                <span class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-secondary">
                                    Baca
                                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

</x-layouts.public-layout>
