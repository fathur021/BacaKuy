<x-layouts.app-layout>
    @php
        $grup = [
            'identity' => [
                'judul' => 'Identitas Redaksi',
                'keterangan' => 'Nama dan informasi dasar yang dipakai di seluruh portal.',
                'ikon' => 'badge',
            ],
            'meta' => [
                'judul' => 'Header & Informasi Publik',
                'keterangan' => 'Tautan cepat dan nilai yang tampil di baris atas halaman.',
                'ikon' => 'public',
            ],
            'footer' => [
                'judul' => 'Layanan Footer',
                'keterangan' => 'Tautan layanan dan sindikasi di bagian bawah halaman.',
                'ikon' => 'link',
            ],
        ];
    @endphp

    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">settings</span>
                    Sistem / Pengaturan Portal
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Pengaturan Portal</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Identitas dan tautan yang ditampilkan di seluruh halaman publik.</p>
            </div>

            <span class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-secondary">Dapat Diubah</span>
        </div>

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Status Portal</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">Aktif</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Jumlah Pengaturan</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $settings->count() }}</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Grup Tersedia</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $settings->pluck('group')->unique()->count() }}</p>
            </div>
            <div class="rounded border-l-2 border-outline bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Hak Perubahan</p>
                <p class="mt-space-xs font-headline text-lg font-bold text-primary">Administrator</p>
            </div>
        </div>

        <form method="POST" action="{{ route('cms.settings.update') }}" class="rounded bg-surface-container-lowest p-space-md shadow-sm">
            @csrf
            @method('PATCH')

            @foreach ($settings->groupBy('group') as $group => $items)
                @php
                    $info = $grup[$group] ?? [
                        'judul' => \Illuminate\Support\Str::headline($group),
                        'keterangan' => '',
                        'ikon' => 'tune',
                    ];
                @endphp

                <section class="mb-space-lg">
                    <div class="mb-space-md flex flex-wrap items-start justify-between gap-space-sm border-b border-surface-variant pb-space-xs">
                        <div class="flex items-start gap-space-sm">
                            <span class="material-symbols-outlined mt-0.5 text-base text-secondary">{{ $info['ikon'] }}</span>
                            <div>
                                <h2 class="font-headline text-base font-bold text-primary">{{ $info['judul'] }}</h2>
                                @if ($info['keterangan'])
                                    <p class="mt-0.5 text-[11px] text-on-surface-variant">{{ $info['keterangan'] }}</p>
                                @endif
                            </div>
                        </div>
                        <span class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] uppercase tracking-wider text-outline">{{ $items->count() }} nilai</span>
                    </div>

                    <div class="grid grid-cols-1 gap-space-md md:grid-cols-2">
                        @foreach ($items as $setting)
                            <div class="rounded bg-surface-container-low p-space-md shadow-sm">
                                <div class="mb-space-sm flex items-start justify-between gap-space-sm">
                                    <div>
                                        <p class="font-headline text-sm font-bold text-primary">{{ $setting->label }}</p>
                                        <p class="mt-0.5 text-[10px] uppercase tracking-widest text-outline">{{ $setting->key }}</p>
                                    </div>
                                    <span class="text-[10px] font-bold text-outline">#{{ $setting->sort_order }}</span>
                                </div>

                                <div>
                                    <x-ui.input-label for="label-{{ $setting->id }}" :value="__('Teks Tampil')" />
                                    <x-ui.text-input
                                        id="label-{{ $setting->id }}"
                                        name="settings[{{ $setting->id }}][label]"
                                        type="text"
                                        class="mt-space-xs block w-full"
                                        :value="old('settings.{$setting->id}.label', $setting->label)"
                                        required
                                    />
                                    <x-ui.input-error class="mt-space-xs" :messages="$errors->get('settings.{$setting->id}.label')" />
                                </div>

                                <div class="mt-space-sm">
                                    <x-ui.input-label for="value-{{ $setting->id }}" :value="__('Nilai / Tautan')" />
                                    <x-ui.text-input
                                        id="value-{{ $setting->id }}"
                                        name="settings[{{ $setting->id }}][value]"
                                        type="text"
                                        class="mt-space-xs block w-full"
                                        :value="old('settings.{$setting->id}.value', $setting->value)"
                                    />
                                    <x-ui.input-error class="mt-space-xs" :messages="$errors->get('settings.{$setting->id}.value')" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            @if ($settings->isEmpty())
                <p class="py-space-lg text-center text-xs text-on-surface-variant">Belum ada pengaturan yang tersedia.</p>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-space-sm border-t border-surface-variant pt-space-md">
                <p class="text-[11px] text-on-surface-variant">Nilai kosong membuat tautan terkait tidak ditampilkan di portal.</p>
                <x-ui.primary-button>{{ __('Simpan Perubahan') }}</x-ui.primary-button>
            </div>
        </form>
    </div>
</x-layouts.app-layout>
