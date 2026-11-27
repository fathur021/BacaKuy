<x-app-layout>
    <div class="mx-auto max-w-[1360px] space-y-space-lg">
        <section class="flex flex-col justify-between gap-space-md border-b border-surface-variant pb-space-lg lg:flex-row lg:items-end">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-secondary">Publikasi &bull; Kategori</span>
                <h1 class="mt-space-xs font-headline text-3xl leading-tight text-primary sm:text-4xl">Kanal Berita</h1>
                <p class="mt-space-xs max-w-2xl text-xs leading-relaxed text-on-surface-variant">
                    Susun kanal yang dipakai pembaca untuk menjelajahi arsip berita. Slug dipakai sebagai alamat halaman kategori.
                </p>
            </div>
            <a href="{{ route('categories.create') }}" class="flex w-fit items-center gap-1 rounded bg-secondary px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                <span class="material-symbols-outlined text-base">add_circle</span>
                Tambah Kategori
            </a>
        </section>

        @if (session('success'))
            <div class="border-l-2 border-secondary bg-surface-container px-space-md py-space-sm text-xs font-semibold text-on-surface">
                {{ session('success') }}
            </div>
        @endif

        <section class="overflow-hidden rounded border border-surface-variant bg-surface-container-lowest shadow-sm">
            <div class="flex items-center justify-between border-b border-surface-variant bg-surface-container px-space-md py-space-sm">
                <h2 class="font-headline text-base font-bold text-primary">Daftar Kategori</h2>
                <span class="text-[10px] uppercase tracking-wider text-outline">{{ $categories->total() }} kanal</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm font-bold">#</th>
                            <th class="px-space-md py-space-sm font-bold">Nama</th>
                            <th class="px-space-md py-space-sm font-bold">Slug</th>
                            <th class="px-space-md py-space-sm font-bold">Artikel</th>
                            <th class="px-space-md py-space-sm font-bold">Dibuat</th>
                            <th class="px-space-md py-space-sm text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-variant">
                        @forelse ($categories as $category)
                            <tr class="transition hover:bg-surface-container-lowest">
                                <td class="px-space-md py-space-sm text-outline">{{ $loop->iteration }}</td>
                                <td class="px-space-md py-space-sm">
                                    <span class="flex items-center gap-space-xs font-semibold text-primary">
                                        <span class="material-symbols-outlined text-base text-secondary">folder</span>
                                        {{ $category->name }}
                                    </span>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">/{{ $category->slug }}</td>
                                <td class="px-space-md py-space-sm">
                                    <span class="font-headline text-base font-bold text-secondary">{{ $category->posts_count }}</span>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $category->created_at?->format('d M Y') }}</td>
                                <td class="px-space-md py-space-sm">
                                    <div class="flex justify-end gap-space-xs">
                                        <a href="{{ route('categories.show', $category) }}" target="_blank" rel="noopener" class="rounded border border-surface-variant px-space-xs py-1 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-primary hover:text-primary">Lihat</a>
                                        <a href="{{ route('categories.edit', $category) }}" class="rounded border border-surface-variant px-space-xs py-1 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-secondary hover:text-secondary">Edit</a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded border border-surface-variant px-space-xs py-1 text-[10px] font-bold uppercase tracking-wider text-secondary transition hover:border-secondary hover:bg-surface-container">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-space-md py-space-xl text-center text-on-surface-variant">
                                    Belum ada kategori. Tambahkan kanal pertama agar artikel bisa dikelompokkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="border-t border-surface-variant px-space-md py-space-sm">
                    {{ $categories->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
