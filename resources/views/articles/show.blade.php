<x-layouts.public-layout :title="$post->title">

    @php
        $publishedAt = ($post->published_at ?? $post->created_at)?->format('d M Y');
        $authorName = $post->user?->name ?? config('app.name', 'BacaKuy');
    @endphp

    <section class="mx-auto w-full max-w-[1360px] px-margin-mobile py-space-xl lg:px-margin">
        <div class="flex flex-wrap items-center justify-between gap-space-sm">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-space-xs rounded border border-surface-variant px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-secondary hover:text-secondary">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Kembali ke Beranda
            </a>
            <span class="text-[11px] font-bold uppercase tracking-widest text-outline">
                Arsip BacaKuy &bull; {{ $publishedAt }}
            </span>
        </div>

        <div class="mt-space-lg grid grid-cols-1 items-start gap-space-xl lg:grid-cols-12">
            {{-- ===== KONTEN UTAMA ===== --}}
            <article class="lg:col-span-8">
                <div class="mb-space-sm flex items-center gap-space-sm">
                    @if ($post->category)
                        <a href="{{ route('categories.show', $post->category) }}" class="text-[11px] font-bold uppercase tracking-wider text-secondary transition hover:underline">
                            {{ $post->category->name }}
                        </a>
                    @endif
                    <span class="h-px w-16 bg-secondary"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-outline">Liputan</span>
                </div>

                <h1 class="font-headline text-4xl leading-[1.1] text-primary sm:text-5xl lg:text-6xl">
                    {{ $post->title }}
                </h1>

                <div class="mt-space-md flex flex-wrap items-center gap-x-space-md gap-y-space-xs border-y border-surface-variant py-space-sm text-[11px] uppercase tracking-wider text-on-surface-variant">
                    <span class="font-bold text-on-surface">Oleh {{ $authorName }}</span>
                    @if ($post->user)
                        <a href="{{ route('authors.show', $post->user) }}" class="font-bold text-secondary transition hover:underline">
                            Profil penulis
                        </a>
                    @endif
                    <span>&bull;</span>
                    <span>{{ $publishedAt }}</span>
                    <span>&bull;</span>
                    <span>BacaKuy</span>
                </div>

                @if ($post->image)
                    <div class="mt-space-lg overflow-hidden rounded bg-surface-container shadow-sm">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
                    </div>
                @endif

                <div class="mt-space-lg font-headline text-lg leading-loose text-on-surface [&_blockquote]:my-space-md [&_blockquote]:border-l-2 [&_blockquote]:border-secondary [&_blockquote]:pl-space-md [&_blockquote]:italic [&_blockquote]:text-primary [&_h2]:mb-space-sm [&_h2]:mt-space-lg [&_h2]:font-headline [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-primary [&_h3]:mt-space-md [&_h3]:font-headline [&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-primary [&_img]:my-space-md [&_img]:w-full [&_img]:rounded [&_ol]:mb-space-md [&_ol]:list-decimal [&_ol]:pl-space-lg [&_p]:mb-space-md [&_ul]:mb-space-md [&_ul]:list-disc [&_ul]:pl-space-lg">
                    {!! $post->safeContent() !!}
                </div>

                <div class="mt-space-xl flex flex-wrap items-center justify-between gap-space-md rounded bg-surface-container-low p-space-md shadow-sm">
                    <div class="flex items-center gap-space-sm">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-primary font-headline text-sm font-bold text-on-primary">
                            {{ strtoupper(substr($authorName, 0, 1)) }}
                        </span>
                        <div>
                            <span class="block text-xs font-bold text-primary">{{ $authorName }}</span>
                            <span class="block text-[10px] uppercase tracking-wider text-outline">Penulis BacaKuy</span>
                        </div>
                    </div>
                    <span class="flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-wider text-outline">
                        <span class="material-symbols-outlined text-base text-secondary">link</span>
                        Bagikan artikel ini
                    </span>
                </div>

                {{-- ===== RUANG KOMENTAR ===== --}}
                <section class="mt-space-xl">
                    <div class="mb-space-md flex items-end justify-between gap-space-md border-b border-surface-variant pb-space-xs">
                        <h2 class="font-headline text-2xl font-bold text-primary">Ruang Diskusi</h2>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-outline">{{ $comments->count() }} tanggapan</span>
                    </div>

                    <div class="space-y-space-sm">
                        @forelse ($comments as $comment)
                            <div class="rounded bg-surface-container-lowest p-space-md shadow-sm">
                                <div class="flex gap-space-sm">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-primary-container font-headline text-xs font-bold text-on-primary">
                                        {{ strtoupper(substr($comment->authorName(), 0, 2)) }}
                                    </span>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-space-sm">
                                            <span class="text-xs font-bold text-primary">{{ $comment->authorName() }}</span>
                                            <span class="text-[10px] text-outline">{{ $comment->created_at?->diffForHumans() }}</span>
                                        </div>
                                        <p class="mt-space-xs whitespace-pre-line text-sm leading-relaxed text-on-surface-variant">
                                            {{ $comment->body }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded bg-surface-container p-space-md text-xs leading-relaxed text-on-surface-variant">
                                Belum ada komentar yang disetujui. Jadilah yang pertama membuka diskusi.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-space-lg rounded border border-surface-variant bg-surface-container-low p-space-md shadow-sm">
                        <form method="POST" action="{{ route('comments.store', $post) }}" class="space-y-space-sm">
                            @csrf

                            @guest
                                <div class="grid grid-cols-1 gap-space-sm sm:grid-cols-2">
                                    <div>
                                        <label for="guest_name" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Nama</label>
                                        <input id="guest_name" name="guest_name" type="text" value="{{ old('guest_name') }}" required maxlength="80" placeholder="Nama yang tampil di artikel" class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface placeholder:text-outline focus:border-secondary focus:ring-secondary">
                                        @error('guest_name')
                                            <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="guest_email" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Surel</label>
                                        <input id="guest_email" name="guest_email" type="email" value="{{ old('guest_email') }}" required maxlength="150" placeholder="Tidak ditampilkan di artikel" class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface placeholder:text-outline focus:border-secondary focus:ring-secondary">
                                        @error('guest_email')
                                            <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            @endguest

                            <div class="hidden" aria-hidden="true">
                                <label for="website">Jangan isi kolom ini</label>
                                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                            </div>

                            <div>
                                <label for="body" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Tanggapan Anda</label>
                                <textarea id="body" name="body" rows="4" placeholder="Tulis tanggapan yang santai dan bermanfaat..." class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm leading-relaxed text-on-surface placeholder:text-outline focus:border-secondary focus:ring-secondary">{{ old('body') }}</textarea>

                                @error('body')
                                    <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                                @enderror
                                @error('website')
                                    <p class="mt-space-xs text-[11px] font-medium text-secondary">Komentar tidak dapat dikirim.</p>
                                @enderror
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-space-sm">
                                <span class="text-[10px] uppercase tracking-wider text-outline">
                                    @auth
                                        Komentar atas nama {{ Auth::user()->name }}
                                    @else
                                        Nama dan surel hanya dipakai redaksi
                                    @endauth
                                    &bull; maksimal 1000 karakter &bull; menunggu moderasi
                                </span>
                                <button type="submit" class="flex items-center gap-space-xs rounded bg-primary px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-primary transition hover:bg-primary-container">
                                    <span class="material-symbols-outlined text-base">send</span>
                                    Kirim Komentar
                                </button>
                            </div>
                        </form>

                        @guest
                            <p class="mt-space-sm text-[10px] text-outline">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="font-bold text-secondary hover:underline">Masuk</a>
                                untuk komentar tanpa mengisi nama dan surel.
                            </p>
                        @endguest
                    </div>
                </section>

                <div class="mt-space-xl flex flex-wrap items-center justify-between gap-space-sm border-t border-surface-variant pt-space-md">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-space-xs rounded border border-secondary px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-secondary transition hover:bg-secondary hover:text-on-secondary">
                        <span class="material-symbols-outlined text-base">arrow_back</span>
                        Kembali ke Beranda
                    </a>
                    <span class="text-[10px] uppercase tracking-wider text-outline">BacaKuy &bull; Jurnalisme Independen</span>
                </div>
            </article>

            {{-- ===== SIDEBAR TERKAIT ===== --}}
            <aside class="space-y-space-lg lg:col-span-4">
                <div class="rounded bg-surface-container-low p-space-md shadow-sm">
                    <div class="mb-space-md flex items-center justify-between border-b border-surface-variant pb-space-xs">
                        <h2 class="font-headline text-xl font-bold text-primary">Artikel Terkait</h2>
                        <span class="material-symbols-outlined text-lg text-secondary">history_edu</span>
                    </div>
                    <ol class="space-y-space-md">
                        @forelse ($related->take(4) as $index => $item)
                            <li class="flex items-start gap-space-sm">
                                <span class="w-6 shrink-0 font-headline text-xl font-bold leading-none text-secondary">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <div>
                                    <a href="{{ route('articles.show', $item) }}" class="block text-sm font-bold leading-snug text-primary transition hover:text-secondary">
                                        {{ $item->title }}
                                    </a>
                                    <span class="mt-1 block text-[10px] uppercase tracking-wider text-outline">
                                        {{ $item->category?->name ?? 'Berita' }} &bull;
                                        {{ ($item->published_at ?? $item->created_at)?->format('d M Y') }}
                                    </span>
                                </div>
                            </li>
                        @empty
                            <li class="text-xs text-on-surface-variant">
                                Belum ada artikel terkait. Tulisan baru akan muncul di sini setelah dipublikasikan.
                            </li>
                        @endforelse
                    </ol>
                </div>

                @if ($post->category)
                    <div class="rounded bg-primary p-space-md shadow-md text-on-primary">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-secondary-container">Kanal Berita</span>
                        <p class="mt-space-xs font-headline text-base font-bold leading-snug">
                            {{ $post->category->name }}
                        </p>
                        <a href="{{ route('categories.show', $post->category) }}" class="mt-space-md inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-secondary-container hover:underline">
                            Lihat arsip kanal
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                @endif
            </aside>
        </div>
    </section>

</x-layouts.public-layout>
