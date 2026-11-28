@php
    $jenis = session()->has('error') ? 'error' : 'success';
    $pesan = session($jenis);
@endphp

@if ($pesan)
    <div
        x-data="{ tampil: true }"
        x-init="setTimeout(() => { tampil = false }, 5000)"
        x-show="tampil"
        x-cloak
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="translate-y-2 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition duration-200 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        role="status"
        aria-live="polite"
        class="fixed bottom-space-lg right-space-lg z-[100] flex max-w-sm items-start gap-space-sm rounded border border-surface-variant bg-surface-container-lowest px-space-md py-space-sm shadow-lg"
    >
        <span @class([
            'material-symbols-outlined text-base',
            'text-primary' => $jenis === 'success',
            'text-secondary' => $jenis === 'error',
        ])>
            {{ $jenis === 'success' ? 'check_circle' : 'error' }}
        </span>
        <p class="flex-1 text-xs font-semibold leading-relaxed text-on-surface">{{ $pesan }}</p>
        <button type="button" @click="tampil = false" aria-label="Tutup notifikasi" class="text-outline transition hover:text-on-surface">
            <span class="material-symbols-outlined text-base">close</span>
        </button>
    </div>
@endif
