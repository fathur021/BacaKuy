<x-public-layout :title="'BacaKuy — Portal Berita Digital'" :categories="$categories">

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

        $lead = $posts->first();
        $sideStories = $posts->slice(1, 3);
        $followingStories = $posts->slice(4);
    @endphp

    {{-- ===== BERITA UTAMA ===== --}}
    <section class="mx-auto w-full max-w-[1360px] px-margin-mobile pt-space-md lg:px-margin">
        <div class="mb-space-md flex flex-wrap items-center justify-between gap-space-sm rounded bg-surface-container-low px-space-md py-space-xs">
            <div class="flex items-center gap-space-sm">
                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Laporan Khusus</span>
                <span class="text-outline-variant">&bull;</span>
                <span class="text-xs font-medium text-on-surface-variant">Infrastruktur &amp; Poros Logistik Nasional</span>
            </div>
            <div class="flex items-center gap-space-md text-[11px] text-on-surface-variant">
                <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-secondary"></span> Edisi Cetak No. 14.892/XXIV</span>
                <span class="hidden md:inline">&bull;</span>
                <span class="hidden md:inline">Terbit 7 Hari Seminggu</span>
            </div>
        </div>

        @if ($lead)
            <div class="grid grid-cols-1 gap-space-lg lg:grid-cols-12">
                <article class="lg:col-span-7">
                    <div class="mb-space-xs flex items-center gap-space-xs">
                        <span class="rounded bg-secondary px-space-xs py-0.5 text-[10px] uppercase tracking-wider text-on-secondary">Utama</span>
                        @if ($lead->category)
                            <a href="{{ route('categories.show', $lead->category) }}" class="text-[11px] font-bold uppercase tracking-wider text-secondary">
                                {{ $lead->category->name }}
                            </a>
                        @endif
                    </div>

                    <h1 class="mb-space-sm font-headline text-4xl leading-tight text-primary transition hover:text-primary-container sm:text-5xl">
                        <a href="{{ route('articles.show', $lead) }}">{{ $lead->title }}</a>
                    </h1>

                    <p class="mb-space-md font-headline text-lg italic leading-relaxed text-on-surface-variant">
                        {{ Str::limit(strip_tags($lead->content), 220) }}
                    </p>

                    <div class="flex flex-wrap items-center gap-x-space-sm gap-y-2 pb-space-md text-[11px] uppercase tracking-wider text-on-surface-variant">
                        <span class="font-semibold text-on-surface">Oleh Tim BacaKuy</span>
                        <span>&bull;</span>
                        <span class="font-bold text-secondary">{{ $lead->published_at?->format('d M Y') ?? $lead->created_at?->format('d M Y') }}</span>
                        <span>&bull;</span>
                        <span>6 Min Baca</span>
                    </div>

                    <a href="{{ route('articles.show', $lead) }}" class="mb-space-sm block overflow-hidden rounded bg-surface-container">
                        <img class="h-[360px] w-full object-cover transition duration-500 hover:scale-[1.01]" src="{{ $coverUrl($lead) }}" alt="{{ $lead->title }}">
                    </a>

                    <p class="mb-space-md text-xs italic leading-relaxed text-on-surface-variant">
                        {{ Str::limit(strip_tags($lead->content), 180) }}
                    </p>

                    <div class="mb-space-md rounded bg-surface-container-low p-space-md shadow-sm">
                        <h4 class="mb-space-xs flex items-center gap-space-xs text-[11px] font-bold uppercase tracking-wider text-primary">
                            <span class="material-symbols-outlined text-lg text-secondary">fact_check</span>
                            Poin Kunci
                        </h4>
                        <ul class="space-y-space-xs text-xs text-on-surface">
                            <li class="flex items-start gap-space-xs"><span class="font-bold text-secondary">&bull;</span> Ringkasan perubahan dan dampaknya bagi pembaca.</li>
                            <li class="flex items-start gap-space-xs"><span class="font-bold text-secondary">&bull;</span> Konteks kebijakan yang mendasari pemberitaan ini.</li>
                            <li class="flex items-start gap-space-xs"><span class="font-bold text-secondary">&bull;</span> Langkah berikutnya yang perlu diperhatikan publik.</li>
                        </ul>
                    </div>

                    <div class="flex items-center justify-between pt-space-xs">
                        <a href="{{ route('articles.show', $lead) }}" class="flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-secondary hover:underline">
                            Baca Laporan Selengkapnya
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    </div>
                </article>

                <aside class="space-y-space-lg lg:col-span-5">
                    @forelse ($sideStories as $index => $story)
                        <article class="rounded bg-surface-container-low p-space-md shadow-sm transition hover:shadow">
                            <div class="mb-space-xs flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">
                                    {{ $story->category?->name ?? 'Berita' }}
                                </span>
                                <span class="text-[10px] text-on-surface-variant">{{ $story->created_at?->diffForHumans() }}</span>
                            </div>

                            <h2 class="mb-space-xs font-headline text-xl leading-snug text-primary transition hover:text-primary-container">
                                <a href="{{ route('articles.show', $story) }}">{{ $story->title }}</a>
                            </h2>

                            <div class="my-space-xs grid grid-cols-3 items-start gap-space-sm">
                                <p class="col-span-2 line-clamp-3 text-xs leading-relaxed text-on-surface-variant">
                                    {{ Str::limit(strip_tags($story->content), 180) }}
                                </p>
                                <a href="{{ route('articles.show', $story) }}">
                                    <img class="h-20 w-full rounded object-cover shadow-sm" src="{{ $coverUrl($story, $index + 1) }}" alt="{{ $story->title }}">
                                </a>
                            </div>

                            <div class="flex items-center gap-space-xs pt-space-xs text-[10px] text-outline">
                                <span>Tim BacaKuy</span>
                                <span>&bull;</span>
                                <span>{{ $story->created_at?->format('d M Y') }}</span>
                            </div>
                        </article>
                    @empty
                        <div class="rounded bg-surface-container-low p-space-lg text-center text-xs text-on-surface-variant">
                            Belum ada berita pendamping. Terbitkan artikel dari dashboard untuk mengisi ruang ini.
                        </div>
                    @endforelse
                </aside>
            </div>
        @else
            <div class="rounded border border-dashed border-surface-variant bg-surface-container-lowest p-12 text-center">
                <h1 class="font-headline text-3xl text-primary">Belum ada artikel terbit</h1>
                <p class="mx-auto mt-3 max-w-xl text-sm text-on-surface-variant">
                    Halaman depan akan menampilkan laporan utama begitu ada artikel berstatus publish.
                </p>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="mt-6 inline-block rounded bg-secondary px-space-md py-space-sm text-xs font-bold uppercase tracking-wider text-on-secondary">
                        Daftar Jadi Penulis
                    </a>
                @endif
            </div>
        @endif
    </section>

    {{-- PEMISAH --}}
    <div class="mx-auto my-space-xl w-full max-w-[1360px] px-margin-mobile lg:px-margin">
        <div class="h-1 w-24 bg-primary"></div>
        <div class="-mt-px h-px w-full bg-surface-variant"></div>
    </div>

    {{-- ===== RUBRIK REDAKSI ===== --}}
    <section id="artikel" class="mx-auto w-full max-w-[1360px] px-margin-mobile lg:px-margin">
        <div class="grid grid-cols-1 items-start gap-space-lg lg:grid-cols-12">
            {{-- Berita terkini --}}
            <div class="space-y-space-lg lg:col-span-5">
                <div class="flex items-center justify-between pb-space-xs">
                    <div class="flex items-center gap-space-xs">
                        <span class="h-2.5 w-2.5 bg-secondary"></span>
                        <h2 class="font-headline text-lg font-bold text-primary">Berita Terkini &amp; Investigasi</h2>
                    </div>
                    <span class="text-[10px] uppercase tracking-wider text-outline">Pembaruan Langsung</span>
                </div>

                @forelse ($followingStories as $index => $story)
                    <article class="flex gap-space-md rounded bg-surface-container-lowest p-space-md shadow-sm transition hover:shadow">
                        <img class="h-28 w-28 shrink-0 rounded object-cover shadow-sm" src="{{ $coverUrl($story, $index + 3) }}" alt="{{ $story->title }}">
                        <div class="flex flex-col justify-between">
                            <div>
                                <div class="mb-1 flex items-center gap-space-xs">
                                    <span class="rounded bg-surface-container px-1.5 py-0.5 text-[10px] font-semibold uppercase text-secondary">{{ $story->category?->name ?? 'Berita' }}</span>
                                    <span class="text-[10px] text-on-surface-variant">{{ $story->created_at?->diffForHumans() }}</span>
                                </div>
                                <h3 class="font-headline text-base font-bold leading-snug text-primary transition hover:text-secondary">
                                    <a href="{{ route('articles.show', $story) }}">{{ $story->title }}</a>
                                </h3>
                            </div>
                            <p class="mt-1 line-clamp-2 text-xs text-on-surface-variant">{{ Str::limit(strip_tags($story->content), 140) }}</p>
                            <div class="mt-2 flex items-center justify-between text-[10px] text-outline">
                                <span>{{ $story->created_at?->format('d M Y') }}</span>
                                <span class="material-symbols-outlined text-base">bookmark_border</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded bg-surface-container-low p-space-md text-xs text-on-surface-variant">
                        Artikel berikutnya akan muncul di sini setelah kamu mempublikasikan lebih banyak tulisan.
                    </div>
                @endforelse

                <div class="rounded bg-surface-container-high p-space-md shadow-sm">
                    <div class="mb-1 flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-wider text-secondary">
                        <span class="material-symbols-outlined text-sm">visibility</span>
                        Laporan Investigasi Khusus
                    </div>
                    <h3 class="mb-space-xs font-headline text-base font-bold leading-snug text-primary">Mendalami Jejak Kebijakan Publik dari Hulu ke Hilir</h3>
                    <p class="mb-space-sm text-xs leading-relaxed text-on-surface-variant">
                        Serial investigasi kolaboratif BacaKuy menelusuri keputusan, dampak, dan akuntabilitasnya bagi masyarakat.
                    </p>
                    <div class="flex items-center justify-between text-[10px] text-on-surface-variant">
                        <span>Tim Investigasi BacaKuy</span>
                        <span class="flex items-center gap-1 font-bold text-primary">Baca Serial <span class="material-symbols-outlined text-sm">arrow_forward</span></span>
                    </div>
                </div>
            </div>

            {{-- Pilihan redaksi --}}
            <div class="space-y-space-lg lg:col-span-4">
                <div class="flex items-center justify-between pb-space-xs">
                    <div class="flex items-center gap-space-xs">
                        <span class="h-2.5 w-2.5 bg-primary"></span>
                        <h2 class="font-headline text-lg font-bold text-primary">Pilihan Redaksi</h2>
                    </div>
                    <span class="text-[10px] uppercase tracking-wider text-outline">Analisis &amp; Esai</span>
                </div>

                <article class="rounded bg-surface-container-low p-space-lg shadow-sm">
                    <div class="mb-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">Tajuk Rencana</div>
                    <h3 class="mb-space-sm font-headline text-xl font-bold leading-snug text-primary">Menakar Ulang Kemandirian Fiskal Daerah di Era Transformasi Digital</h3>
                    <blockquote class="my-space-md rounded bg-surface-container p-space-md font-headline text-base italic leading-relaxed text-primary shadow-sm">
                        Kemandirian daerah bukan sekadar kemampuan memungut retribusi, melainkan kecakapan mengubah belanja modal menjadi produktivitas riil rakyat.
                    </blockquote>
                    <p class="mb-space-md text-xs leading-relaxed text-on-surface-variant">
                        Ketimpangan pendapatan antardaerah membutuhkan sinkronisasi data yang terbuka dan bebas kepentingan elektoral.
                    </p>
                    <div class="flex items-center gap-space-sm">
                        <img class="h-12 w-12 rounded object-cover shadow-sm" src="{{ $fallbackImages[6] }}" alt="Kolumnis BacaKuy">
                        <div>
                            <div class="text-xs font-bold text-primary">Tim Opini BacaKuy</div>
                            <div class="text-[10px] text-on-surface-variant">Guru Besar Ekonomi Pembangunan</div>
                        </div>
                    </div>
                </article>

                <article class="rounded bg-surface-container-lowest p-space-md shadow-sm">
                    <div class="mb-space-xs flex items-center gap-space-xs">
                        <span class="rounded bg-primary px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-on-primary">Deep Dive</span>
                        <span class="text-[10px] text-on-surface-variant">Geopolitik Pasifik</span>
                    </div>
                    <h3 class="mb-space-xs font-headline text-base font-bold leading-snug text-primary">Poros Maritim Pasifik Selatan dan Posisi Netralitas Aktif</h3>
                    <p class="mb-space-sm line-clamp-3 text-xs text-on-surface-variant">
                        Dinamika keamanan regional menuntut postur diplomasi maritim yang tegas dan berorientasi hukum internasional.
                    </p>
                    <div class="flex items-center justify-between text-[10px] text-outline">
                        <span>Oleh Tim BacaKuy</span>
                        <span class="font-bold text-secondary">Ulasan Ahli</span>
                    </div>
                </article>

                <div class="rounded bg-surface-container-low p-space-md shadow-sm">
                    <div class="mb-space-xs flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-primary">
                        <span class="material-symbols-outlined text-sm text-secondary">analytics</span>
                        Indikator Makroekonomi Pekan Ini
                    </div>
                    <div class="mt-space-xs grid grid-cols-2 gap-space-sm">
                        <div class="rounded bg-surface-container-lowest p-space-xs shadow-sm">
                            <span class="block text-[10px] text-on-surface-variant">Inflasi YoY</span>
                            <span class="font-headline text-lg font-bold text-primary">2.28%</span>
                            <span class="text-[10px] text-tertiary">Terkendali</span>
                        </div>
                        <div class="rounded bg-surface-container-lowest p-space-xs shadow-sm">
                            <span class="block text-[10px] text-on-surface-variant">IHSG Sesi I</span>
                            <span class="font-headline text-lg font-bold text-primary">7,741.2</span>
                            <span class="text-[10px] text-secondary">-0.34% Koreksi</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar kanan --}}
            <aside class="space-y-space-lg lg:col-span-3">
                <div class="rounded bg-surface-container-low p-space-md shadow-sm">
                    <div class="mb-space-sm flex items-center justify-between pb-space-xs">
                        <h2 class="flex items-center gap-1 font-headline text-lg font-bold text-primary">
                            <span class="material-symbols-outlined text-xl text-secondary">local_fire_department</span>
                            Terbaru
                        </h2>
                        <span class="text-[10px] font-semibold uppercase text-outline">24 Jam</span>
                    </div>
                    <ol class="space-y-space-sm">
                        @forelse ($posts->take(5) as $index => $post)
                            <li class="flex items-start gap-space-sm pb-space-sm">
                                <span class="w-6 shrink-0 font-headline text-xl font-bold leading-none text-secondary">{{ $index + 1 }}</span>
                                <div>
                                    <a href="{{ route('articles.show', $post) }}" class="block text-xs font-bold leading-snug text-primary hover:text-secondary">{{ $post->title }}</a>
                                    <span class="mt-1 block text-[10px] text-on-surface-variant">{{ $post->created_at?->format('d M Y') }}</span>
                                </div>
                            </li>
                        @empty
                            <li class="text-xs text-on-surface-variant">Belum ada artikel.</li>
                        @endforelse
                    </ol>
                </div>

                <div class="rounded bg-surface-container-lowest p-space-md shadow-sm">
                    <h3 class="mb-space-sm flex items-center justify-between pb-space-xs text-[11px] font-bold uppercase tracking-wider text-primary">
                        <span>Topik Hangat</span>
                        <span class="material-symbols-outlined text-sm text-outline">history_edu</span>
                    </h3>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse ($categories->take(6) as $category)
                            <a href="{{ route('categories.show', $category) }}" class="rounded bg-surface-container px-2.5 py-1 text-[10px] text-on-surface transition hover:bg-primary hover:text-on-primary">
                                #{{ Str::replace(' ', '', $category->name) }}
                            </a>
                        @empty
                            <span class="text-[10px] text-on-surface-variant">Topik akan muncul setelah kategori dibuat.</span>
                        @endforelse
                    </div>
                </div>

                <div class="rounded bg-primary p-space-md shadow-md text-on-primary">
                    <div class="mb-space-xs flex items-center gap-space-xs text-secondary-container">
                        <span class="material-symbols-outlined text-lg">mail</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Surat Kabar Digital</span>
                    </div>
                    <h3 class="mb-space-xs font-headline text-base font-bold leading-tight">Analisis Mendalam Setiap Subuh</h3>
                    <p class="mb-space-md text-[11px] leading-relaxed text-on-primary-container">
                        Kurasi ringkasan politik, moneter, dan hukum pilihan redaksi langsung di kotak masuk kamu.
                    </p>
                    <form class="space-y-space-xs" onsubmit="event.preventDefault()">
                        <input type="email" placeholder="Alamat email Anda..." class="w-full rounded bg-surface-container-lowest px-space-sm py-2 text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary-container">
                        <button type="submit" class="w-full rounded bg-secondary px-space-sm py-2 text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-on-secondary-container">
                            Berlangganan Gratis
                        </button>
                    </form>
                    <span class="mt-2 block text-center text-[10px] text-on-primary-container">Tanpa spam. Berhenti berlangganan kapan saja.</span>
                </div>
            </aside>
        </div>
    </section>

    {{-- ===== KANAL KATEGORI ===== --}}
    @forelse ($categories->chunk(4) as $chunkIndex => $chunk)
        <section @if ($chunkIndex === 0) id="kategori" @endif class="mx-auto mt-space-xl w-full max-w-[1360px] px-margin-mobile lg:px-margin">
            <div class="rounded bg-surface-container-low p-space-lg shadow-sm">
                <div class="mb-space-lg flex flex-col gap-2 pb-space-sm sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-space-sm">
                        <span class="h-3 w-3 bg-secondary"></span>
                        <h2 class="font-headline text-xl font-bold text-primary">
                            {{ $chunkIndex === 0 ? 'Kanal Pilihan' : 'Jelajahi Kategori' }}
                        </h2>
                        <span class="hidden text-xs text-on-surface-variant md:inline">
                            {{ $chunkIndex === 0 ? 'Topik yang paling banyak dibaca hari ini' : 'Ruang untuk setiap minat dan bidang' }}
                        </span>
                    </div>
                    <a href="{{ $chunkIndex === 0 ? url('/#kategori') : url('/#artikel') }}" class="flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-secondary hover:underline">
                        Lihat Semua <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-space-lg sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($chunk as $category)
                        @php $imageIndex = ($chunkIndex * 4 + $loop->index) % count($fallbackImages); @endphp
                        <a href="{{ route('categories.show', $category) }}" class="group flex flex-col justify-between rounded bg-surface-container-lowest p-space-md shadow-sm transition hover:shadow">
                            <div>
                                <div class="mb-space-sm overflow-hidden rounded">
                                    <img class="h-36 w-full object-cover transition duration-300 group-hover:scale-105" src="{{ $fallbackImages[$imageIndex] }}" alt="{{ $category->name }}">
                                </div>
                                <span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-secondary">Kanal Berita</span>
                                <h3 class="mb-2 font-headline text-base font-bold leading-snug text-primary group-hover:text-secondary">{{ $category->name }}</h3>
                                <p class="line-clamp-2 text-xs text-on-surface-variant">
                                    {{ $category->posts_count }} artikel tersedia di kanal ini.
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-3 text-[10px] text-outline">
                                <span>{{ $category->posts_count }} artikel</span>
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @empty
        <section id="kategori" class="mx-auto mt-space-xl w-full max-w-[1360px] px-margin-mobile lg:px-margin">
            <div class="rounded bg-surface-container-low p-space-lg text-center text-sm text-on-surface-variant">
                Belum ada kategori. Kategori akan muncul setelah dibuat dari dashboard.
            </div>
        </section>
    @endforelse

</x-public-layout>
