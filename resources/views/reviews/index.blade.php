<x-app-layout>
    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">rate_review</span>
                    Utama / Review Redaksi
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Antrean Review Redaksi</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Periksa naskah draft dan setujui artikel yang siap tampil di portal.</p>
            </div>

            <div class="flex flex-wrap gap-space-sm">
                <button type="button" class="flex items-center gap-space-xs rounded bg-surface-container-lowest px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface shadow-sm transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-base">filter_list</span>
                    Filter Antrean
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-space-md flex items-center gap-space-sm rounded bg-tertiary-fixed px-space-md py-space-sm text-xs font-semibold text-on-tertiary-fixed-variant shadow-sm">
                <span class="material-symbols-outlined text-base">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-3">
            <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Total Antrean</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $posts->total() }}</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Halaman Saat Ini</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $posts->currentPage() }} / {{ $posts->lastPage() }}</p>
            </div>
            <div class="rounded border-l-2 border-outline bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Status Naskah</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">Draft</p>
            </div>
        </div>

        <div class="rounded bg-surface-container-lowest shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-space-sm border-b border-surface-variant p-space-md">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Naskah Menunggu Tinjauan</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Persetujuan akan langsung mengubah status menjadi publish.</p>
                </div>
                <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">Redaksi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm">Judul</th>
                            <th class="px-space-md py-space-sm">Penulis</th>
                            <th class="px-space-md py-space-sm">Kategori</th>
                            <th class="px-space-md py-space-sm">Status</th>
                            <th class="px-space-md py-space-sm">Dibuat</th>
                            <th class="px-space-md py-space-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                            <tr class="border-t border-surface-variant">
                                <td class="px-space-md py-space-sm font-semibold text-primary">{{ $post->title }}</td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->user?->name ?? 'Tim BacaKuy' }}</td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->category?->name ?? 'Umum' }}</td>
                                <td class="px-space-md py-space-sm">
                                    <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Draft</span>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-space-md py-space-sm">
                                    <div class="flex flex-wrap items-center gap-space-sm">
                                        <form method="POST" action="{{ route('reviews.approve', $post) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded bg-secondary px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                                                Setujui &amp; Terbitkan
                                            </button>
                                        </form>
                                        <a href="{{ route('posts.edit', $post) }}" class="text-[11px] font-semibold text-primary hover:text-secondary hover:underline">Sunting</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-surface-variant">
                                <td colspan="6" class="px-space-md py-space-lg text-center text-xs text-on-surface-variant">
                                    Tidak ada naskah draft. Semua artikel sudah ditinjau.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($posts->hasPages())
                <div class="flex flex-wrap items-center justify-between gap-space-sm border-t border-surface-variant p-space-md">
                    @if ($posts->onFirstPage())
                        <span class="rounded bg-surface-container px-space-sm py-space-xs text-[11px] font-semibold text-outline">Sebelumnya</span>
                    @else
                        <a href="{{ $posts->previousPageUrl() }}" class="rounded bg-surface-container px-space-sm py-space-xs text-[11px] font-semibold text-primary transition hover:bg-surface-container-high">Sebelumnya</a>
                    @endif

                    <span class="text-[11px] text-on-surface-variant">Halaman {{ $posts->currentPage() }} dari {{ $posts->lastPage() }}</span>

                    @if ($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}" class="rounded bg-secondary px-space-sm py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">Berikutnya</a>
                    @else
                        <span class="rounded bg-surface-container px-space-sm py-space-xs text-[11px] font-semibold text-outline">Berikutnya</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
