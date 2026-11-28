@php
    $total = $pendingComments + $draftPosts;
@endphp

<details class="relative">
    <summary aria-label="Notifikasi" class="relative flex h-8 w-8 cursor-pointer list-none items-center justify-center rounded text-on-surface-variant transition hover:bg-surface-container hover:text-primary">
        <span class="material-symbols-outlined text-lg">notifications</span>
        @if ($total > 0)
            <span class="absolute right-0 top-0 flex h-4 min-w-4 items-center justify-center rounded-full bg-secondary px-1 text-[9px] font-bold text-on-secondary">{{ $total }}</span>
        @endif
    </summary>

    <div class="absolute right-0 top-full z-40 mt-1 w-72 rounded border border-surface-variant bg-surface-container-lowest p-1 shadow-lg">
        <p class="px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-widest text-outline">Notifikasi Redaksi</p>

        <a href="{{ route('cms.comments', ['status' => 'pending']) }}" class="flex items-center gap-space-sm rounded px-space-sm py-space-xs text-xs text-on-surface transition hover:bg-surface-container">
            <span class="material-symbols-outlined text-base text-secondary">chat_bubble</span>
            <span class="flex-1">Komentar menunggu moderasi</span>
            <span class="font-headline font-bold text-primary">{{ $pendingComments }}</span>
        </a>

        <a href="{{ route('reviews.index') }}" class="flex items-center gap-space-sm rounded px-space-sm py-space-xs text-xs text-on-surface transition hover:bg-surface-container">
            <span class="material-symbols-outlined text-base text-secondary">rate_review</span>
            <span class="flex-1">Draf menunggu tinjauan</span>
            <span class="font-headline font-bold text-primary">{{ $draftPosts }}</span>
        </a>

        @if ($total === 0)
            <p class="px-space-sm py-space-xs text-[11px] text-on-surface-variant">Semua antrean sudah tertangani.</p>
        @endif
    </div>
</details>
