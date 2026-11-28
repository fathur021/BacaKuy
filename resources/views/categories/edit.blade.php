<x-layouts.app-layout>
    <div class="mx-auto max-w-[1360px] space-y-space-lg">
        <section class="flex flex-col justify-between gap-space-md border-b border-surface-variant pb-space-lg lg:flex-row lg:items-end">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-secondary">Publikasi &bull; Sunting Kategori</span>
                <h1 class="mt-space-xs font-headline text-3xl leading-tight text-primary sm:text-4xl">Sunting Kanal</h1>
                <p class="mt-space-xs max-w-2xl text-xs leading-relaxed text-on-surface-variant">
                    Perbarui nama dan slug kategori. Perubahan slug akan mengubah alamat halaman kategori di portal.
                </p>
            </div>
            <a href="{{ route('categories.index') }}" class="flex w-fit items-center gap-1 rounded border border-surface-variant bg-surface-container-lowest px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:border-primary hover:text-primary">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Kembali
            </a>
        </section>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="grid grid-cols-1 items-start gap-space-lg lg:grid-cols-12">
            @csrf
            @method('PUT')

            <section class="rounded border border-surface-variant bg-surface-container-lowest p-space-md shadow-sm lg:col-span-8">
                <div class="mb-space-md flex items-center gap-space-xs border-b border-surface-variant pb-space-sm">
                    <span class="material-symbols-outlined text-lg text-secondary">folder</span>
                    <h2 class="font-headline text-base font-bold text-primary">Identitas Kanal</h2>
                </div>

                <div class="space-y-space-md">
                    <div>
                        <label for="name" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Nama Kategori</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required autofocus class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 font-headline text-lg text-primary focus:border-secondary focus:ring-secondary">
                        @error('name')
                            <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Slug</label>
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" required class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface focus:border-secondary focus:ring-secondary">
                        <p class="mt-space-xs text-[10px] text-outline">Alamat saat ini: <a href="{{ route('categories.show', $category) }}" target="_blank" rel="noopener" class="font-semibold text-secondary hover:underline">/categories/{{ $category->slug }}</a></p>
                        @error('slug')
                            <p class="mt-space-xs text-[11px] font-medium text-secondary">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <aside class="space-y-space-lg lg:col-span-4">
                <div class="rounded border border-surface-variant bg-surface-container-lowest p-space-md shadow-sm">
                    <h2 class="font-headline text-base font-bold text-primary">Ringkasan</h2>
                    <dl class="mt-space-md space-y-space-xs text-xs">
                        <div class="flex justify-between border-b border-surface-variant pb-space-xs">
                            <dt class="text-on-surface-variant">Dibuat</dt>
                            <dd class="font-semibold text-primary">{{ $category->created_at?->format('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-on-surface-variant">Artikel</dt>
                            <dd class="font-headline text-base font-bold text-secondary">{{ $category->posts()->count() }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="flex items-center gap-space-sm">
                    <button type="submit" class="flex items-center gap-1 rounded bg-secondary px-space-md py-space-xs text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                        <span class="material-symbols-outlined text-base">save</span>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('categories.index') }}" class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:text-primary">Batal</a>
                </div>
            </aside>
        </form>
    </div>
</x-layouts.app-layout>
