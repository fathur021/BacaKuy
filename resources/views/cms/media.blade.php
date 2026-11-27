<x-app-layout>
    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">photo_library</span>
                    Publikasi / Pustaka Media
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Pustaka Media</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Kumpulan gambar yang terpasang pada artikel dan siap dipakai kembali.</p>
            </div>

            <button type="button" class="flex items-center gap-space-xs rounded bg-secondary px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                <span class="material-symbols-outlined text-base">upload</span>
                Unggah Media
            </button>
        </div>

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-3">
            <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Total Aset</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $media->count() }}</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Format Utama</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">Gambar</p>
            </div>
            <div class="rounded border-l-2 border-outline bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Sisa Kuota</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">517.6 GB</p>
            </div>
        </div>

        <div class="mb-space-lg rounded bg-surface-container-lowest p-space-md shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-space-sm">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Kuota Penyimpanan</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">482.4 GB / 1 TB telah terpakai.</p>
                </div>
                <span class="font-headline text-lg font-bold text-secondary">48%</span>
            </div>
            <div class="mt-space-md h-2 w-full rounded bg-surface-container">
                <div class="h-2 w-1/2 rounded bg-secondary"></div>
            </div>
        </div>

        <div class="rounded bg-surface-container-lowest p-space-md shadow-sm">
            <div class="mb-space-md flex flex-wrap items-center justify-between gap-space-sm">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Aset Terbaru</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Urutan mengikuti waktu unggah terakhir.</p>
                </div>
                <button type="button" class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-primary transition hover:bg-surface-container-high">Lihat Semua</button>
            </div>

            @if ($media->isNotEmpty())
                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($media as $post)
                        <article class="rounded bg-surface-container-low p-space-sm shadow-sm">
                            @if (! empty($post->image))
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-32 w-full rounded object-cover shadow-sm">
                            @else
                                <div class="flex h-32 w-full flex-col items-center justify-center gap-space-xs rounded bg-surface-container text-on-surface-variant">
                                    <span class="material-symbols-outlined text-3xl text-outline">photo_library</span>
                                    <span class="text-[10px]">Belum ada gambar</span>
                                </div>
                            @endif
                            <h3 class="mt-space-sm line-clamp-2 text-xs font-bold leading-snug text-primary">{{ $post->title }}</h3>
                            <p class="mt-space-xs text-[10px] text-on-surface-variant">{{ $post->created_at?->format('d M Y') }}</p>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded border border-dashed border-surface-variant bg-surface-container-low p-space-lg text-center">
                    <span class="material-symbols-outlined text-3xl text-outline">photo_library</span>
                    <p class="mt-space-sm text-xs font-semibold text-primary">Belum ada media</p>
                    <p class="mt-space-xs text-[11px] text-on-surface-variant">Unggah gambar pertama untuk mengisi pustaka media.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
