<x-layouts.app-layout>
    <div class="mx-auto max-w-[1360px] space-y-space-lg">
        <section class="flex flex-col justify-between gap-space-md border-b border-surface-variant pb-space-lg lg:flex-row lg:items-end">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-secondary">Publikasi &bull; Sunting Artikel</span>
                <h1 class="mt-space-xs font-headline text-3xl leading-tight text-primary sm:text-4xl">Sunting Artikel</h1>
                <p class="mt-space-xs max-w-2xl text-xs leading-relaxed text-on-surface-variant">
                    Perbarui naskah, kategori, dan status publikasi. Perubahan akan langsung tersimpan pada artikel ini.
                </p>
            </div>
            <a href="{{ route('posts.index') }}" class="flex w-fit items-center gap-1 rounded border border-surface-variant bg-surface-container-lowest px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-primary hover:text-primary">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Kembali
            </a>
        </section>

        @if ($errors->any())
            <div class="border-l-2 border-secondary bg-surface-container px-space-md py-space-sm text-xs text-on-surface">
                <p class="font-bold">Periksa kembali isian berikut:</p>
                <ul class="mt-space-xs list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data" class="grid grid-cols-1 items-start gap-space-lg lg:grid-cols-12">
            @csrf
            @method('PUT')

            <div class="space-y-space-lg lg:col-span-8">
                <section class="rounded border border-surface-variant bg-surface-container-lowest p-space-md shadow-sm">
                    <div class="mb-space-md flex items-center gap-space-xs border-b border-surface-variant pb-space-sm">
                        <span class="material-symbols-outlined text-lg text-secondary">article</span>
                        <h2 class="font-headline text-base font-bold text-primary">Naskah Artikel</h2>
                    </div>

                    <div class="space-y-space-md">
                        <div>
                            <label for="title" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Judul</label>
                            <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required autofocus class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 font-headline text-lg text-primary focus:border-secondary focus:ring-secondary">
                            @error('title')
                                <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="slug" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Slug <span class="font-normal normal-case tracking-normal text-outline">(opsional)</span></label>
                            <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface focus:border-secondary focus:ring-secondary">
                            @error('slug')
                                <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="content" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Isi Artikel</label>
                            <textarea id="content" name="content" rows="12" required class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm leading-relaxed text-on-surface focus:border-secondary focus:ring-secondary">{{ old('content', $post->content) }}</textarea>
                            @error('content')
                                <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>
            </div>

            <aside class="space-y-space-lg lg:col-span-4">
                <section class="rounded border border-surface-variant bg-surface-container-lowest p-space-md shadow-sm">
                    <div class="mb-space-md flex items-center gap-space-xs border-b border-surface-variant pb-space-sm">
                        <span class="material-symbols-outlined text-lg text-secondary">publish</span>
                        <h2 class="font-headline text-base font-bold text-primary">Publikasi</h2>
                    </div>

                    <div class="space-y-space-md">
                        <div>
                            <label for="category_id" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Kategori</label>
                            <select id="category_id" name="category_id" required class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface focus:border-secondary focus:ring-secondary">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Status</label>
                            <select id="status" name="status" required class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface focus:border-secondary focus:ring-secondary">
                                <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draf</option>
                                <option value="publish" {{ old('status', $post->status) === 'publish' ? 'selected' : '' }}>Terbitkan</option>
                            </select>
                            @error('status')
                                <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="published_at" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Tanggal Terbit <span class="font-normal normal-case tracking-normal text-outline">(opsional)</span></label>
                            <input id="published_at" name="published_at" type="date" value="{{ old('published_at', $post->published_at?->format('Y-m-d')) }}" class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface focus:border-secondary focus:ring-secondary">
                            @error('published_at')
                                <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="image" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Gambar Utama</label>
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="mb-space-xs h-24 w-full rounded object-cover">
                            @endif
                            <input id="image" name="image" type="file" accept="image/*" class="mt-space-xs block w-full text-xs text-on-surface-variant file:mr-space-xs file:rounded file:border-0 file:bg-primary file:px-space-sm file:py-space-xs file:text-[10px] file:font-bold file:uppercase file:tracking-wider file:text-on-primary">
                            <p class="mt-space-xs text-[10px] text-outline">Kosongkan jika tidak diganti.</p>
                            @error('image')
                                <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <div class="flex items-center gap-space-sm">
                    <button type="submit" class="flex items-center gap-1 rounded bg-secondary px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                        <span class="material-symbols-outlined text-base">save</span>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('posts.index') }}" class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:text-primary">Batal</a>
                </div>
            </aside>
        </form>
    </div>
</x-layouts.app-layout>
