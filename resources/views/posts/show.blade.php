<x-layouts.app-layout>
    <div class="mx-auto max-w-[1360px] space-y-space-lg">
        <section class="flex flex-col justify-between gap-space-md border-b border-surface-variant pb-space-lg lg:flex-row lg:items-end">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-secondary">Publikasi &bull; Pratinjau Artikel</span>
                <h1 class="mt-space-xs max-w-4xl font-headline text-3xl leading-tight text-primary sm:text-4xl">{{ $post->title }}</h1>
                <div class="mt-space-sm flex flex-wrap items-center gap-space-sm text-[11px] text-on-surface-variant">
                    <span class="rounded bg-surface-container px-space-xs py-0.5 font-bold uppercase tracking-wider text-secondary">{{ $post->category?->name ?? 'Tanpa kategori' }}</span>
                    <span>&bull;</span>
                    <span>Dibuat {{ $post->created_at?->format('d M Y H:i') }}</span>
                    @if ($post->published_at)
                        <span>&bull;</span>
                        <span>Terbit {{ $post->published_at->format('d M Y') }}</span>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-space-xs">
                @if ($post->status === 'publish')
                    <a href="{{ route('articles.show', $post) }}" target="_blank" rel="noopener" class="flex items-center gap-1 rounded border border-surface-variant bg-surface-container-lowest px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-primary hover:text-primary">
                        <span class="material-symbols-outlined text-base">public</span>
                        Lihat di Portal
                    </a>
                @else
                    <span class="flex items-center gap-1 rounded bg-surface-container px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                        <span class="material-symbols-outlined text-base">edit_note</span>
                        Masih Draf
                    </span>
                @endif
                <a href="{{ route('posts.edit', $post) }}" class="flex items-center gap-1 rounded bg-secondary px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                    <span class="material-symbols-outlined text-base">edit</span>
                    Sunting
                </a>
            </div>
        </section>

        <div class="grid grid-cols-1 items-start gap-space-lg lg:grid-cols-12">
            <article class="rounded border border-surface-variant bg-surface-container-lowest p-space-lg shadow-sm lg:col-span-8">
                @if ($post->image)
                    <div class="mb-space-md overflow-hidden rounded bg-surface-container">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="max-h-96 w-full object-cover">
                    </div>
                @endif

                <div class="whitespace-pre-line font-headline text-lg leading-relaxed text-on-surface">
                    {{ $post->content }}
                </div>

                <div class="mt-space-lg flex items-center justify-between border-t border-surface-variant pt-space-sm text-[11px] uppercase tracking-wider text-outline">
                    <a href="{{ route('posts.index') }}" class="font-bold text-secondary hover:underline">&larr; Kembali ke daftar</a>
                    <span>BacaKuy Redaksi</span>
                </div>
            </article>

            <aside class="space-y-space-lg lg:col-span-4">
                <div class="rounded border border-surface-variant bg-surface-container-lowest p-space-md shadow-sm">
                    <h2 class="font-headline text-base font-bold text-primary">Informasi Publikasi</h2>
                    <dl class="mt-space-md space-y-space-xs text-xs">
                        <div class="flex justify-between gap-space-sm border-b border-surface-variant pb-space-xs">
                            <dt class="text-on-surface-variant">Penulis</dt>
                            <dd class="text-right font-semibold text-primary">{{ $post->user?->name ?? Auth::user()->name }}</dd>
                        </div>
                        <div class="flex justify-between gap-space-sm border-b border-surface-variant pb-space-xs">
                            <dt class="text-on-surface-variant">Status</dt>
                            <dd class="text-right font-semibold text-secondary">{{ $post->status === 'publish' ? 'Terbit' : 'Draf' }}</dd>
                        </div>
                        <div class="flex justify-between gap-space-sm border-b border-surface-variant pb-space-xs">
                            <dt class="text-on-surface-variant">Slug</dt>
                            <dd class="max-w-40 truncate text-right font-semibold text-primary">/{{ $post->slug }}</dd>
                        </div>
                        <div class="flex justify-between gap-space-sm">
                            <dt class="text-on-surface-variant">Gambar</dt>
                            <dd class="text-right font-semibold text-primary">{{ $post->image ? 'Ada' : 'Tidak ada' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded bg-primary p-space-md text-on-primary shadow-sm">
                    <span class="flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary-container">
                        <span class="material-symbols-outlined text-base">rate_review</span>
                        Langkah Berikutnya
                    </span>
                    <p class="mt-space-sm text-[11px] leading-relaxed text-on-primary-container">
                        {{ $post->status === 'draft' ? 'Artikel ini menunggu persetujuan redaksi sebelum tayang.' : 'Artikel sudah tayang dan dapat dibaca publik.' }}
                    </p>
                    <a href="{{ route('reviews.index') }}" class="mt-space-md inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-secondary-container hover:underline">
                        Buka Review Redaksi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app-layout>
