<x-layouts.app-layout>
    @php
        $trendingCount = $tags->filter(fn ($tag) => $tag['status'] === 'Trending')->count();
        $totalArticles = $tags->sum('articles');
    @endphp

    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">tag</span>
                    Publikasi / Tagar
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Peta Tagar Redaksi</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Pantau label kategori yang paling sering dipakai artikel dan tanggapan pembacanya.</p>
            </div>

            <a href="{{ route('categories.create') }}" class="flex items-center gap-space-xs rounded bg-secondary px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                <span class="material-symbols-outlined text-base">add</span>
                Tambah Tagar
            </a>
        </div>

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-3">
            <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Total Tagar</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $tags->count() }}</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Sedang Trending</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $trendingCount }}</p>
            </div>
            <div class="rounded border-l-2 border-outline bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Total Artikel Terlabel</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $totalArticles }}</p>
            </div>
        </div>

        <div class="rounded bg-surface-container-lowest shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-space-sm border-b border-surface-variant p-space-md">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Daftar Label</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Status menandakan kelayakan label untuk sorotan beranda.</p>
                </div>
                <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">Indeks Publikasi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm">Nama Tagar</th>
                            <th class="px-space-md py-space-sm">Slug</th>
                            <th class="px-space-md py-space-sm">Status</th>
                            <th class="px-space-md py-space-sm">Artikel</th>
                            <th class="px-space-md py-space-sm">Tanggapan</th>
                            <th class="px-space-md py-space-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tags as $tag)
                            <tr class="border-t border-surface-variant">
                                <td class="px-space-md py-space-sm font-semibold text-primary">{{ $tag['name'] }}</td>
                                <td class="px-space-md py-space-sm">
                                    <code class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] text-on-surface-variant">{{ $tag['slug'] }}</code>
                                </td>
                                <td class="px-space-md py-space-sm">
                                    <span class="rounded px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider {{ in_array($tag['status'], ['Trending', 'Topik Khusus']) ? 'bg-secondary text-on-secondary' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $tag['status'] }}
                                    </span>
                                </td>
                                <td class="px-space-md py-space-sm font-headline text-sm font-bold text-primary">{{ $tag['articles'] }}</td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $tag['responses'] }}</td>
                                <td class="px-space-md py-space-sm">
                                    <a href="{{ route('categories.edit', $tag['category']) }}" class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-primary transition hover:bg-surface-container-high">Kelola</a>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-surface-variant">
                                <td colspan="6" class="px-space-md py-space-lg text-center text-xs text-on-surface-variant">
                                    Belum ada tagar. Tambahkan label pertama untuk mengelompokkan artikel.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app-layout>
