<x-app-layout>
    @php
        $waitingCount = $comments->where('status', 'Menunggu')->count();
        $flaggedCount = $comments->where('status', 'Ditandai')->count();
    @endphp

    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">chat_bubble</span>
                    Interaksi &amp; Tim / Komentar
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Moderasi Komentar</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Tinjau tanggapan pembaca sebelum tampil di halaman artikel.</p>
            </div>

            <button type="button" class="flex items-center gap-space-xs rounded bg-surface-container-lowest px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface shadow-sm transition hover:bg-surface-container">
                <span class="material-symbols-outlined text-base">download</span>
                Ekspor Komentar
            </button>
        </div>

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-3">
            <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Total Masuk</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $comments->count() }}</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Menunggu Tinjauan</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $waitingCount }}</p>
            </div>
            <div class="rounded border-l-2 border-outline bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Ditandai</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $flaggedCount }}</p>
            </div>
        </div>

        <div class="rounded bg-surface-container-lowest shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-space-sm border-b border-surface-variant p-space-md">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Antrean Tanggapan</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Prioritaskan komentar ditandai sebelum menyetujui yang lain.</p>
                </div>
                <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">Meja Moderasi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm">Nama</th>
                            <th class="px-space-md py-space-sm">Jenis Akun</th>
                            <th class="px-space-md py-space-sm">Status</th>
                            <th class="px-space-md py-space-sm">Artikel</th>
                            <th class="px-space-md py-space-sm">Isi Komentar</th>
                            <th class="px-space-md py-space-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($comments as $comment)
                            <tr class="border-t border-surface-variant align-top">
                                <td class="px-space-md py-space-sm font-semibold text-primary">{{ $comment['name'] }}</td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $comment['type'] }}</td>
                                <td class="px-space-md py-space-sm">
                                    <span class="rounded px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $comment['status'] === 'Ditandai' ? 'bg-secondary text-on-secondary' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $comment['status'] }}
                                    </span>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $comment['article'] }}</td>
                                <td class="px-space-md py-space-sm text-on-surface">{{ $comment['body'] }}</td>
                                <td class="px-space-md py-space-sm">
                                    <div class="flex flex-wrap gap-space-xs">
                                        <button type="button" class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-primary transition hover:bg-surface-container-high">Setujui</button>
                                        <button type="button" class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-secondary transition hover:bg-surface-container-high">Tolak</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-surface-variant">
                                <td colspan="6" class="px-space-md py-space-lg text-center text-xs text-on-surface-variant">
                                    Antrean komentar kosong. Semua tanggapan sudah ditinjau.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
