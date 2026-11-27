<x-app-layout>
    <div class="mx-auto max-w-[1360px] space-y-space-lg">
        {{-- ===== SAPAAN ===== --}}
        <section class="flex flex-col justify-between gap-space-md border-b border-surface-variant pb-space-lg lg:flex-row lg:items-end">
            <div>
                <span class="flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-[0.25em] text-secondary">
                    <span class="h-2 w-2 rounded-full bg-secondary"></span>
                    Overview &bull; {{ now()->translatedFormat('l, d F Y') }}
                </span>
                <h1 class="mt-space-xs font-headline text-3xl leading-tight text-primary sm:text-4xl">
                    Selamat datang, {{ Auth::user()->name }}.
                </h1>
                <p class="mt-space-xs max-w-2xl text-xs leading-relaxed text-on-surface-variant">
                    Ringkasan produksi redaksi hari ini. Tinjau draf yang menunggu persetujuan sebelum artikel tayang ke pembaca.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-space-xs">
                <a href="{{ route('reviews.index') }}" class="flex items-center gap-1 rounded border border-surface-variant bg-surface-container-lowest px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-surface transition hover:border-secondary hover:text-secondary">
                    <span class="material-symbols-outlined text-base">rate_review</span>
                    Antrean Review
                </a>
                <a href="{{ route('posts.create') }}" class="flex items-center gap-1 rounded bg-secondary px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                    <span class="material-symbols-outlined text-base">add_circle</span>
                    Tulis Artikel
                </a>
            </div>
        </section>

        @if (session('success'))
            <div class="border-l-2 border-secondary bg-surface-container px-space-md py-space-sm text-xs font-semibold text-on-surface">
                {{ session('success') }}
            </div>
        @endif

        {{-- ===== METRIK ===== --}}
        <section class="grid grid-cols-2 gap-space-md lg:grid-cols-4">
            @php
                $metrics = [
                    ['Total Artikel', $stats['total'], 'article', 'text-primary'],
                    ['Sudah Terbit', $stats['publish'], 'check_circle', 'text-tertiary'],
                    ['Menunggu Review', $stats['draft'], 'rate_review', 'text-secondary'],
                    ['Kanal Berita', $stats['categories'], 'folder', 'text-primary'],
                ];
            @endphp

            @foreach ($metrics as [$label, $value, $icon, $color])
                <div class="rounded border border-surface-variant bg-surface-container-lowest p-space-md shadow-sm">
                    <div class="flex items-start justify-between gap-space-xs">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">{{ $label }}</p>
                        <span class="material-symbols-outlined text-lg {{ $color }}">{{ $icon }}</span>
                    </div>
                    <p class="mt-space-sm font-headline text-3xl font-bold leading-none text-primary">{{ $value }}</p>
                    <p class="mt-space-xs text-[10px] text-outline">Data akun Anda</p>
                </div>
            @endforeach
        </section>

        {{-- ===== KONTEN ===== --}}
        <section class="grid grid-cols-1 items-start gap-space-lg lg:grid-cols-12">
            <div class="overflow-hidden rounded border border-surface-variant bg-surface-container-lowest shadow-sm lg:col-span-8">
                <div class="flex items-center justify-between gap-space-sm border-b border-surface-variant px-space-md py-space-sm">
                    <div>
                        <h2 class="font-headline text-lg font-bold text-primary">Artikel Terbaru</h2>
                        <p class="text-[10px] uppercase tracking-wider text-outline">Produksi terakhir</p>
                    </div>
                    <a href="{{ route('posts.index') }}" class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-secondary hover:underline">
                        Lihat semua
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-xs">
                        <thead class="bg-surface-container text-[10px] uppercase tracking-wider text-on-surface-variant">
                            <tr>
                                <th class="px-space-md py-space-sm font-bold">Judul</th>
                                <th class="px-space-md py-space-sm font-bold">Kategori</th>
                                <th class="px-space-md py-space-sm font-bold">Status</th>
                                <th class="px-space-md py-space-sm font-bold">Dibuat</th>
                                <th class="px-space-md py-space-sm text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-variant">
                            @forelse ($latestPosts as $post)
                                <tr class="transition hover:bg-surface-container-lowest">
                                    <td class="px-space-md py-space-sm">
                                        <p class="font-semibold leading-snug text-primary">{{ $post->title }}</p>
                                        <p class="mt-0.5 text-[10px] text-outline">/{{ $post->slug }}</p>
                                    </td>
                                    <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->category?->name ?? '-' }}</td>
                                    <td class="px-space-md py-space-sm">
                                        @if ($post->status === 'publish')
                                            <span class="inline-flex items-center gap-1 rounded bg-tertiary-fixed px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-on-tertiary-fixed-variant">
                                                <span class="material-symbols-outlined text-xs">check_circle</span>
                                                Terbit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">
                                                <span class="material-symbols-outlined text-xs">edit_note</span>
                                                Draf
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->created_at?->format('d M Y') }}</td>
                                    <td class="px-space-md py-space-sm">
                                        <div class="flex justify-end gap-space-xs">
                                            <a href="{{ $post->status === 'publish' ? route('articles.show', $post) : route('posts.show', $post) }}" class="rounded border border-surface-variant px-space-xs py-1 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-primary hover:text-primary">Lihat</a>
                                            <a href="{{ route('posts.edit', $post) }}" class="rounded border border-surface-variant px-space-xs py-1 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-secondary hover:text-secondary">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-space-md py-space-xl text-center text-on-surface-variant">
                                        Belum ada artikel. Mulai dengan menekan tombol <strong>Tulis Artikel</strong>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <aside class="space-y-space-lg lg:col-span-4">
                <div class="rounded border border-surface-variant bg-surface-container-lowest p-space-md shadow-sm">
                    <h2 class="font-headline text-lg font-bold text-primary">Alur Publikasi</h2>
                    <p class="mt-0.5 text-[10px] uppercase tracking-wider text-outline">Dari draf ke pembaca</p>

                    <ol class="mt-space-md space-y-space-sm">
                        @php
                            $steps = [
                                ['Tulis draf', 'article', $stats['total']],
                                ['Tinjau redaksi', 'rate_review', $stats['draft']],
                                ['Terbit ke portal', 'publish', $stats['publish']],
                            ];
                        @endphp
                        @foreach ($steps as [$label, $icon, $count])
                            <li class="flex items-center gap-space-sm rounded bg-surface-container-low px-space-sm py-space-xs">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary text-on-primary">
                                    <span class="material-symbols-outlined text-sm">{{ $icon }}</span>
                                </span>
                                <span class="flex-1 text-xs font-semibold text-on-surface">{{ $label }}</span>
                                <span class="font-headline text-lg font-bold text-secondary">{{ $count }}</span>
                            </li>
                        @endforeach
                    </ol>

                    <a href="{{ route('reviews.index') }}" class="mt-space-md flex items-center justify-between border-t border-surface-variant pt-space-sm text-[10px] font-bold uppercase tracking-wider text-secondary hover:underline">
                        Buka antrean review
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>

                <div class="rounded bg-primary p-space-md text-on-primary shadow-sm">
                    <span class="flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary-container">
                        <span class="material-symbols-outlined text-base">lightbulb</span>
                        Catatan Redaksi
                    </span>
                    <p class="mt-space-sm font-headline text-base leading-snug">
                        Artikel berstatus draf belum bisa dibaca publik. Setujui lewat halaman Review Redaksi.
                    </p>
                    <div class="mt-space-md grid grid-cols-2 gap-space-xs text-[10px] text-on-primary-container">
                        <span>Portal v2.4</span>
                        <span class="text-right">BacaKuy Live</span>
                    </div>
                </div>
            </aside>
        </section>
    </div>
</x-app-layout>
