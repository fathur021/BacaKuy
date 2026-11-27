<x-app-layout>
    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">settings</span>
                    Sistem / Pengaturan Portal
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Pengaturan Portal</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Identitas dasar yang ditampilkan di seluruh halaman publik.</p>
            </div>

            <button type="button" class="flex items-center gap-space-xs rounded bg-surface-container-lowest px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface shadow-sm transition hover:bg-surface-container">
                <span class="material-symbols-outlined text-base">history</span>
                Riwayat Perubahan
            </button>
        </div>

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-3">
            <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Status Portal</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">Aktif</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Konfigurasi Tampil</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ count($settings) }}</p>
            </div>
            <div class="rounded border-l-2 border-outline bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Hak Perubahan</p>
                <p class="mt-space-xs font-headline text-lg font-bold text-primary">Administrator</p>
            </div>
        </div>

        <form class="rounded bg-surface-container-lowest p-space-md shadow-sm">
            <div class="mb-space-md flex flex-wrap items-center justify-between gap-space-sm">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Identitas Redaksi</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Nilai saat ini bersifat hanya-baca pada tampilan ini.</p>
                </div>
                <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">Tersinkron</span>
            </div>

            <div class="grid grid-cols-1 gap-space-md md:grid-cols-2">
                @forelse ($settings as $setting)
                    <label class="rounded bg-surface-container-low p-space-md shadow-sm">
                        <span class="mb-space-xs block text-[10px] font-bold uppercase tracking-widest text-secondary">{{ $setting['label'] }}</span>
                        <input type="text" value="{{ $setting['value'] }}" readonly class="w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-space-xs text-xs text-on-surface focus:border-secondary focus:ring-secondary">
                    </label>
                @empty
                    <p class="text-xs text-on-surface-variant md:col-span-2">Belum ada pengaturan yang tersedia.</p>
                @endforelse
            </div>

            <div class="mt-space-md flex flex-wrap items-center justify-between gap-space-sm border-t border-surface-variant pt-space-md">
                <p class="text-[11px] text-on-surface-variant">Perubahan identitas memerlukan persetujuan administrator portal.</p>
                <button type="button" class="rounded bg-secondary px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
