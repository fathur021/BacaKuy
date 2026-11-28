<x-layouts.public-layout :title="'BacaKuy — Portal Berita Digital'" :categories="$categories">

    @php
        $placeholder = asset('images/article-placeholder.svg');

        $coverUrl = fn ($post): string => $post->image
            ? asset('storage/' . $post->image)
            : $placeholder;

        $lead = $posts->first();
        $sideStories = $posts->slice(1, 3);
        $followingStories = $posts->slice(4, 3);
        $specialReport = $posts->slice(7)->first();
        $editorPicks = $posts->slice(8, 2);
    @endphp

    {{-- ===== BERITA UTAMA ===== --}}
    <section class="mx-auto w-full max-w-[1360px] px-margin-mobile pt-space-md lg:px-margin">
        <div class="mb-space-md flex flex-wrap items-center justify-between gap-space-sm rounded bg-surface-container-low px-space-md py-space-xs">
            <div class="flex items-center gap-space-sm">
                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Sorotan Utama</span>
                <span class="text-outline-variant">&bull;</span>
                <span class="text-xs font-medium text-on-surface-variant">{{ $lead?->category?->name ?? 'Seluruh Kanal' }}</span>
            </div>
            <div class="flex items-center gap-space-md text-[11px] text-on-surface-variant">
                @if ($lead)
                    <span class="flex items-center gap-1">
                        <span class="h-2 w-2 rounded-full bg-secondary"></span>
                        Diterbitkan {{ ($lead->published_at ?? $lead->created_at)?->locale('id')->translatedFormat('d F Y') }}
                    </span>
                    <span class="hidden md:inline">&bull;</span>
                    <span class="hidden md:inline">{{ $posts->count() }} Artikel Terbaru</span>
                @else
                    <span>Belum ada artikel terbit</span>
                @endif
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
                        <span class="font-semibold text-on-surface">Oleh {{ $lead->user?->name ?? config('app.name', 'BacaKuy') }}</span>
                        <span>&bull;</span>
                        <span class="font-bold text-secondary">{{ ($lead->published_at ?? $lead->created_at)?->locale('id')->translatedFormat('d F Y') }}</span>
                        <span>&bull;</span>
                        <span>{{ $lead->readingMinutes() }} Min Baca</span>
                    </div>

                    <a href="{{ route('articles.show', $lead) }}" class="mb-space-sm block overflow-hidden rounded bg-surface-container">
                        <img class="h-[360px] w-full object-cover transition duration-500 hover:scale-[1.01]" src="{{ $coverUrl($lead) }}" alt="{{ $lead->title }}">
                    </a>

                    <p class="mb-space-md text-xs italic leading-relaxed text-on-surface-variant">
                        {{ Str::limit(strip_tags($lead->content), 180) }}
                    </p>

                    <div class="flex items-center justify-between pt-space-xs">
                        <a href="{{ route('articles.show', $lead) }}" class="flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-secondary hover:underline">
                            Baca Laporan Selengkapnya
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    </div>
                </article>

                <aside class="space-y-space-lg lg:col-span-5">
                    @forelse ($sideStories as $story)
                        <article class="rounded bg-surface-container-low p-space-md shadow-sm transition hover:shadow">
                            <div class="mb-space-xs flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">
                                    {{ $story->category?->name ?? 'Berita' }}
                                </span>
                                <span class="text-[10px] text-on-surface-variant">{{ ($story->published_at ?? $story->created_at)?->locale('id')->diffForHumans() }}</span>
                            </div>

                            <h2 class="mb-space-xs font-headline text-xl leading-snug text-primary transition hover:text-primary-container">
                                <a href="{{ route('articles.show', $story) }}">{{ $story->title }}</a>
                            </h2>

                            <div class="my-space-xs grid grid-cols-3 items-start gap-space-sm">
                                <p class="col-span-2 line-clamp-3 text-xs leading-relaxed text-on-surface-variant">
                                    {{ Str::limit(strip_tags($story->content), 180) }}
                                </p>
                                <a href="{{ route('articles.show', $story) }}">
                                    <img class="h-20 w-full rounded object-cover shadow-sm" src="{{ $coverUrl($story) }}" alt="{{ $story->title }}">
                                </a>
                            </div>

                            <div class="flex items-center gap-space-xs pt-space-xs text-[10px] text-outline">
                                <span>{{ $story->user?->name ?? config('app.name', 'BacaKuy') }}</span>
                                <span>&bull;</span>
                                <span>{{ ($story->published_at ?? $story->created_at)?->locale('id')->translatedFormat('d F Y') }}</span>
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

                @forelse ($followingStories as $story)
                    <article class="flex gap-space-md rounded bg-surface-container-lowest p-space-md shadow-sm transition hover:shadow">
                        <img class="h-28 w-28 shrink-0 rounded object-cover shadow-sm" src="{{ $coverUrl($story) }}" alt="{{ $story->title }}">
                        <div class="flex flex-col justify-between">
                            <div>
                                <div class="mb-1 flex items-center gap-space-xs">
                                    <span class="rounded bg-surface-container px-1.5 py-0.5 text-[10px] font-semibold uppercase text-secondary">{{ $story->category?->name ?? 'Berita' }}</span>
                                    <span class="text-[10px] text-on-surface-variant">{{ ($story->published_at ?? $story->created_at)?->locale('id')->diffForHumans() }}</span>
                                </div>
                                <h3 class="font-headline text-base font-bold leading-snug text-primary transition hover:text-secondary">
                                    <a href="{{ route('articles.show', $story) }}">{{ $story->title }}</a>
                                </h3>
                            </div>
                            <p class="mt-1 line-clamp-2 text-xs text-on-surface-variant">{{ Str::limit(strip_tags($story->content), 140) }}</p>
                            <div class="mt-2 flex items-center justify-between text-[10px] text-outline">
                                <span>{{ ($story->published_at ?? $story->created_at)?->locale('id')->translatedFormat('d F Y') }}</span>
                                <span class="material-symbols-outlined text-base">bookmark_border</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded bg-surface-container-low p-space-md text-xs text-on-surface-variant">
                        Artikel berikutnya akan muncul di sini setelah kamu mempublikasikan lebih banyak tulisan.
                    </div>
                @endforelse

                @if ($specialReport)
                    <div class="rounded bg-surface-container-high p-space-md shadow-sm">
                        <div class="mb-1 flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-wider text-secondary">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                            Laporan Investigasi Khusus
                        </div>
                        <h3 class="mb-space-xs font-headline text-base font-bold leading-snug text-primary">
                            <a href="{{ route('articles.show', $specialReport) }}">{{ $specialReport->title }}</a>
                        </h3>
                        <p class="mb-space-sm text-xs leading-relaxed text-on-surface-variant">
                            {{ Str::limit(strip_tags($specialReport->content), 180) }}
                        </p>
                        <div class="flex items-center justify-between text-[10px] text-on-surface-variant">
                            <span>{{ $specialReport->user?->name ?? config('app.name', 'BacaKuy') }}</span>
                            <a href="{{ route('articles.show', $specialReport) }}" class="flex items-center gap-1 font-bold text-primary hover:underline">
                                Baca Laporan <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                @endif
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

                @forelse ($editorPicks as $pick)
                    <a href="{{ route('articles.show', $pick) }}" class="group block rounded bg-surface-container-low p-space-md shadow-sm transition hover:shadow">
                        <div class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                            <span class="material-symbols-outlined text-sm">article</span>
                            {{ $loop->first ? 'Tajuk Rencana' : 'Deep Dive' }}
                        </div>
                        <h3 class="mb-space-xs font-headline text-base font-bold leading-snug text-primary transition group-hover:text-secondary">
                            {{ $pick->title }}
                        </h3>
                        <blockquote class="my-space-xs line-clamp-3 text-xs italic leading-relaxed text-on-surface-variant">
                            {{ Str::limit(strip_tags($pick->content), 180) }}
                        </blockquote>
                        <div class="flex items-center justify-between text-[10px] text-outline">
                            <span>{{ $pick->user?->name ?? config('app.name', 'BacaKuy') }}</span>
                            <span>{{ $pick->category?->name ?? 'Umum' }} &bull; {{ $pick->readingMinutes() }} Min Baca</span>
                        </div>
                    </a>
                @empty
                    <div class="rounded bg-surface-container-low p-space-md text-xs text-on-surface-variant">
                        Pilihan redaksi akan muncul setelah beberapa artikel diterbitkan.
                    </div>
                @endforelse
            </div>

            {{-- Sidebar kanan --}}
            <aside class="space-y-space-lg lg:col-span-3">
                <div class="rounded bg-surface-container-low p-space-md shadow-sm">
                    <div class="mb-space-sm flex items-center justify-between pb-space-xs">
                        <h2 class="flex items-center gap-1 font-headline text-lg font-bold text-primary">
                            <span class="material-symbols-outlined text-xl text-secondary">local_fire_department</span>
                            Terbaru
                        </h2>
                        <span class="text-[10px] font-semibold uppercase text-outline">{{ $posts->count() }} Artikel</span>
                    </div>
                    <ol class="space-y-space-sm">
                        @forelse ($posts->take(5) as $index => $post)
                            <li class="flex items-start gap-space-sm pb-space-sm">
                                <span class="w-6 shrink-0 font-headline text-xl font-bold leading-none text-secondary">{{ $index + 1 }}</span>
                                <div>
                                    <a href="{{ route('articles.show', $post) }}" class="block text-xs font-bold leading-snug text-primary hover:text-secondary">{{ $post->title }}</a>
                                    <span class="mt-1 block text-[10px] text-on-surface-variant">{{ ($post->published_at ?? $post->created_at)?->locale('id')->translatedFormat('d F Y') }}</span>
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
                        @php
                            $gambarKanal = $category->latestPublishedImagePost?->image
                                ? asset('storage/' . $category->latestPublishedImagePost->image)
                                : $placeholder;
                        @endphp
                        <a href="{{ route('categories.show', $category) }}" class="group flex flex-col justify-between rounded bg-surface-container-lowest p-space-md shadow-sm transition hover:shadow">
                            <div>
                                <div class="mb-space-sm overflow-hidden rounded">
                                    <img class="h-36 w-full object-cover transition duration-300 group-hover:scale-105" src="{{ $gambarKanal }}" alt="{{ $category->name }}">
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

</x-layouts.public-layout>
