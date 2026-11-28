<x-layouts.app-layout>
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-space-lg">
            <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                <span class="material-symbols-outlined text-sm">pages</span>
                Sistem / Halaman Statis
            </p>
            <h1 class="font-headline text-3xl font-bold text-primary">{{ $page->exists ? 'Sunting Halaman' : 'Tambah Halaman' }}</h1>
            <p class="mt-space-xs text-xs text-on-surface-variant">Isi halaman kelembagaan yang tampil di portal BacaKuy.</p>
        </div>

        <form method="POST" action="{{ $formAction }}" class="space-y-space-lg rounded bg-surface-container-lowest p-space-lg shadow-sm">
            @csrf
            @if ($page->exists)
                @method('PATCH')
            @endif

            <div>
                <x-ui.input-label for="title" :value="__('Judul Halaman')" />
                <x-ui.text-input id="title" name="title" type="text" class="mt-space-xs block w-full" :value="old('title', $page->title)" required autofocus />
                <x-ui.input-error class="mt-space-xs" :messages="$errors->get('title')" />
            </div>

            <div class="grid gap-space-md sm:grid-cols-2">
                <div>
                    <x-ui.input-label for="location" :value="__('Lokasi')" />
                    <x-ui.text-input id="location" name="location" type="text" class="mt-space-xs block w-full" :value="old('location', $page->location)" required />
                    <x-ui.input-error class="mt-space-xs" :messages="$errors->get('location')" />
                </div>

                <div>
                    <x-ui.input-label for="status" :value="__('Status')" />
                    <select id="status" name="status" class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest py-2 text-sm text-on-surface focus:border-secondary focus:ring-secondary">
                        <option value="draft" @selected(old('status', $page->status) === 'draft')>Draf</option>
                        <option value="publish" @selected(old('status', $page->status) === 'publish')>Terbit</option>
                    </select>
                    <x-ui.input-error class="mt-space-xs" :messages="$errors->get('status')" />
                </div>
            </div>

            <div>
                <x-ui.input-label for="body" :value="__('Isi Halaman')" />
                <textarea id="body" name="body" rows="8" class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface placeholder:text-outline focus:border-secondary focus:ring-secondary" placeholder="Tuliskan isi halaman di sini...">{{ old('body', $page->body) }}</textarea>
                <x-ui.input-error class="mt-space-xs" :messages="$errors->get('body')" />
            </div>

            <div class="flex items-center gap-space-sm border-t border-surface-variant pt-space-md">
                <x-ui.primary-button>{{ __('Simpan') }}</x-ui.primary-button>
                <a href="{{ route('cms.pages') }}" class="inline-flex items-center justify-center gap-1 rounded border border-surface-variant bg-surface-container-lowest px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface-variant transition hover:bg-surface-container hover:text-primary focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2">{{ __('Batal') }}</a>
            </div>
        </form>
    </div>
</x-layouts.app-layout>
