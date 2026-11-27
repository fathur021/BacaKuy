<x-app-layout>
    <div class="mx-auto max-w-[1360px] space-y-space-lg">
        <section class="flex flex-col justify-between gap-space-md border-b border-surface-variant pb-space-lg lg:flex-row lg:items-end">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-secondary">Publikasi &bull; Artikel</span>
                <h1 class="mt-space-xs font-headline text-3xl leading-tight text-primary sm:text-4xl">Antrean Produksi Artikel</h1>
                <p class="mt-space-xs max-w-2xl text-xs leading-relaxed text-on-surface-variant">
                    Kelola tulisan milik Anda. Artikel berstatus draf masih menunggu tinjauan sebelum tampil di portal.
                </p>
            </div>
            <a href="{{ route('posts.create') }}" class="flex w-fit items-center gap-1 rounded bg-secondary px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                <span class="material-symbols-outlined text-base">add_circle</span>
                Tulis Artikel
            </a>
        </section>

        @if (session('success'))
            <div class="border-l-2 border-secondary bg-surface-container px-space-md py-space-sm text-xs font-semibold text-on-surface">
                {{ session('success') }}
            </div>
        @endif

        <section class="overflow-hidden rounded border border-surface-variant bg-surface-container-lowest shadow-sm">
            <div class="flex items-center justify-between border-b border-surface-variant bg-surface-container px-space-md py-space-sm">
                <h2 class="font-headline text-base font-bold text-primary">Daftar Artikel</h2>
                <span class="text-[10px] uppercase tracking-wider text-outline">{{ $posts->total() }} tulisan</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm font-bold">#</th>
                            <th class="px-space-md py-space-sm font-bold">Judul</th>
                            <th class="px-space-md py-space-sm font-bold">Gambar</th>
                            <th class="px-space-md py-space-sm font-bold">Kategori</th>
                            <th class="px-space-md py-space-sm font-bold">Status</th>
                            <th class="px-space-md py-space-sm font-bold">Dibuat</th>
                            <th class="px-space-md py-space-sm text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-variant">
                        @forelse ($posts as $post)
                            <tr class="transition hover:bg-surface-container-lowest">
                                <td class="px-space-md py-space-sm text-outline">{{ $loop->iteration }}</td>
                                <td class="px-space-md py-space-sm">
                                    <p class="font-semibold leading-snug text-primary">{{ $post->title }}</p>
                                    <p class="mt-0.5 text-[10px] text-outline">/{{ $post->slug }}</p>
                                </td>
                                <td class="px-space-md py-space-sm">
                                    @if ($post->image)
                                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-10 w-14 rounded object-cover">
                                    @else
                                        <span class="text-[10px] text-outline">Tanpa gambar</span>
                                    @endif
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->category?->name ?? '-' }}</td>
                                <td class="px-space-md py-space-sm">
                                    @if ($post->status === 'publish')
                                        <span class="inline-flex items-center gap-1 rounded bg-tertiary-fixed px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-on-tertiary-fixed-variant">
                                            <span class="material-symbols-outlined text-xs">publish</span> Terbit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">
                                            <span class="material-symbols-outlined text-xs">edit_note</span> Draf
                                        </span>
                                    @endif
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $post->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-space-md py-space-sm">
                                    <div class="flex justify-end gap-space-xs">
                                        <a href="{{ route('posts.show', $post) }}" class="rounded border border-surface-variant px-space-xs py-1 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-primary hover:text-primary">Lihat</a>
                                        <a href="{{ route('posts.edit', $post) }}" class="rounded border border-surface-variant px-space-xs py-1 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-secondary hover:text-secondary">Edit</a>
                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded border border-surface-variant px-space-xs py-1 text-[10px] font-bold uppercase tracking-wider text-secondary transition hover:border-secondary hover:bg-surface-container">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-space-md py-space-xl text-center text-on-surface-variant">
                                    Belum ada artikel. Klik <strong>Tulis Artikel</strong> untuk membuat yang pertama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($posts->hasPages())
                <div class="border-t border-surface-variant px-space-md py-space-sm">
                    {{ $posts->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
