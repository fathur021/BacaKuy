<x-layouts.app-layout>
    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">analytics</span>
                    Interaksi &amp; Tim / Analisis Trafik
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Analisis Trafik</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Ringkasan performa portal dan artikel paling banyak dibaca.</p>
            </div>

            <a href="{{ route('cms.analytics.export') }}" class="flex items-center gap-space-xs rounded bg-surface-container-lowest px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface shadow-sm transition hover:bg-surface-container">
                <span class="material-symbols-outlined text-base">download</span>
                Unduh Laporan
            </a>
        </div>

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($metrics as $metric)
                <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">{{ $metric['label'] }}</p>
                    <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $metric['value'] }}</p>
                    <p class="mt-space-xs text-[11px] font-semibold {{ str_starts_with($metric['change'], '-') ? 'text-secondary' : 'text-tertiary' }}">{{ $metric['change'] }}</p>
                </div>
            @empty
                <div class="rounded bg-surface-container-lowest p-space-md text-xs text-on-surface-variant sm:col-span-2 lg:col-span-4">
                    Belum ada metrik yang tersedia.
                </div>
            @endforelse
        </div>

        <div class="mb-space-lg rounded bg-surface-container-lowest p-space-md shadow-sm">
            <div class="mb-space-md flex flex-wrap items-center justify-between gap-space-sm">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Distribusi Kanal</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Proporsi artikel terbit berdasarkan kategori.</p>
                </div>
                <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">Saat Ini</span>
            </div>

            <div class="space-y-space-md">
                @forelse ($sources as $source)
                    <div>
                        <div class="mb-space-xs flex items-center justify-between gap-space-sm">
                            <span class="text-xs font-semibold text-on-surface">{{ $source['label'] }}</span>
                            <span class="font-headline text-sm font-bold text-primary">{{ $source['value'] }}%</span>
                        </div>
                        <div class="h-2 w-full rounded bg-surface-container">
                            <div class="h-2 rounded bg-secondary" style="width: {{ (int) $source['value'] }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-on-surface-variant">Belum ada data sumber kunjungan.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded bg-surface-container-lowest shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-space-sm border-b border-surface-variant p-space-md">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Artikel Teratas</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Lima tulisan dengan tayangan tertinggi periode ini.</p>
                </div>
                <a href="{{ route('posts.index') }}" class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-primary transition hover:bg-surface-container-high">Detail Trafik</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm">#</th>
                            <th class="px-space-md py-space-sm">Judul Artikel</th>
                            <th class="px-space-md py-space-sm">Kategori</th>
                            <th class="px-space-md py-space-sm">Diterbitkan</th>
                            <th class="px-space-md py-space-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topPosts as $post)
                            <tr class="border-t border-surface-variant">
                                <td class="px-space-md py-space-sm font-headline text-base font-bold text-secondary">{{ $loop->iteration }}</td>
                                <td class="px-space-md py-space-sm font-semibold text-primary">{{ $post->title }}</td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->category?->name ?? 'Umum' }}</td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->published_at?->format('d M Y') ?? '-' }}</td>
                                <td class="px-space-md py-space-sm">
                                    <a href="{{ route('articles.show', $post) }}" class="text-[11px] font-semibold text-secondary hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-surface-variant">
                                <td colspan="5" class="px-space-md py-space-lg text-center text-xs text-on-surface-variant">
                                    Belum ada artikel terbit yang bisa dianalisis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app-layout>
