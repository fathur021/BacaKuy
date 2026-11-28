<x-layouts.app-layout>
    @php
        $publishedCount = $pages->where('status', 'publish')->count();
        $draftCount = $pages->where('status', 'draft')->count();
    @endphp

    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">pages</span>
                    Sistem / Halaman Statis
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Halaman Statis</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Kelola halaman kelembagaan, kebijakan, dan layanan publik.</p>
            </div>

            <a href="{{ route('cms.pages.create') }}" class="flex items-center gap-space-xs rounded bg-secondary px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                <span class="material-symbols-outlined text-base">add</span>
                Tambah Halaman
            </a>
        </div>

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-3">
            <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Total Halaman</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $pages->count() }}</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Terbit</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $publishedCount }}</p>
            </div>
            <div class="rounded border-l-2 border-outline bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Draf</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $draftCount }}</p>
            </div>
        </div>

        <div class="rounded bg-surface-container-lowest shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-space-sm border-b border-surface-variant p-space-md">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Daftar Halaman</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Lokasi menandakan posisi tautan dalam navigasi portal.</p>
                </div>
                <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">Arsip Redaksi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm">Judul</th>
                            <th class="px-space-md py-space-sm">Slug</th>
                            <th class="px-space-md py-space-sm">Lokasi</th>
                            <th class="px-space-md py-space-sm">Status</th>
                            <th class="px-space-md py-space-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pages as $page)
                            <tr class="border-t border-surface-variant">
                                <td class="px-space-md py-space-sm font-semibold text-primary">{{ $page->title }}</td>
                                <td class="px-space-md py-space-sm">
                                    <code class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] text-on-surface-variant">{{ $page->slug }}</code>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $page->location }}</td>
                                <td class="px-space-md py-space-sm">
                                    <span class="rounded px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $page->status === 'publish' ? 'bg-tertiary-fixed text-on-tertiary-fixed-variant' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $page->status === 'publish' ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-space-md py-space-sm">
                                    <div class="flex flex-wrap items-center gap-space-xs">
                                        <a href="{{ route('cms.pages.edit', $page) }}" class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-primary transition hover:bg-surface-container-high">Sunting</a>
                                        <form method="POST" action="{{ route('cms.pages.destroy', $page) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-secondary transition hover:bg-surface-container-high">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-surface-variant">
                                <td colspan="5" class="px-space-md py-space-lg text-center text-xs text-on-surface-variant">
                                    Belum ada halaman statis. Tambahkan halaman pertama untuk melengkapi portal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app-layout>
