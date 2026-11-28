<x-layouts.app-layout>
    <div class="mx-auto w-full max-w-[1400px] space-y-space-lg">
        <section class="flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">chat_bubble</span>
                    Interaksi &amp; Tim / Komentar
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Moderasi Komentar</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Tinjau tanggapan pembaca sebelum tampil di halaman artikel.</p>
            </div>

            <a href="{{ route('cms.comments') }}" class="flex items-center gap-space-xs rounded bg-surface-container-lowest px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-surface shadow-sm transition hover:bg-surface-container">
                <span class="material-symbols-outlined text-base">refresh</span>
                Muat Ulang
            </a>
        </section>

        <section class="grid grid-cols-1 gap-space-md sm:grid-cols-3">
            <a href="{{ route('cms.comments', ['status' => 'pending']) }}" @class([
                'rounded border-l-2 bg-surface-container-lowest p-space-md shadow-sm transition hover:bg-surface-container',
                'border-secondary' => $status === 'pending',
                'border-outline' => $status !== 'pending',
            ])>
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Menunggu Tinjauan</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $pendingCount }}</p>
            </a>
            <a href="{{ route('cms.comments', ['status' => 'approved']) }}" @class([
                'rounded border-l-2 bg-surface-container-lowest p-space-md shadow-sm transition hover:bg-surface-container',
                'border-primary' => $status === 'approved',
                'border-outline' => $status !== 'approved',
            ])>
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Disetujui</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $approvedCount }}</p>
            </a>
            <a href="{{ route('cms.comments', ['status' => 'rejected']) }}" @class([
                'rounded border-l-2 bg-surface-container-lowest p-space-md shadow-sm transition hover:bg-surface-container',
                'border-secondary' => $status === 'rejected',
                'border-outline' => $status !== 'rejected',
            ])>
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Ditolak</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $rejectedCount }}</p>
            </a>
        </section>

        <section class="overflow-hidden rounded bg-surface-container-lowest shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-space-sm border-b border-surface-variant p-space-md">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">
                        {{ $status === 'all' ? 'Semua Komentar' : 'Komentar '.($status === 'pending' ? 'Menunggu' : ($status === 'approved' ? 'Disetujui' : 'Ditolak')) }}
                    </h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Setujui komentar agar tampil di artikel, atau tolak bila tidak sesuai.</p>
                </div>
                <a href="{{ route('cms.comments') }}" @class([
                    'rounded px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider transition',
                    'bg-secondary text-on-secondary' => $status === 'all',
                    'bg-surface-container text-on-surface-variant hover:bg-surface-variant' => $status !== 'all',
                ])>
                    Tampilkan Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm font-bold">Nama</th>
                            <th class="px-space-md py-space-sm font-bold">Artikel</th>
                            <th class="px-space-md py-space-sm font-bold">Isi Komentar</th>
                            <th class="px-space-md py-space-sm font-bold">Waktu</th>
                            <th class="px-space-md py-space-sm font-bold">Status</th>
                            <th class="px-space-md py-space-sm text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-variant">
                        @forelse ($comments as $comment)
                            <tr class="align-top transition hover:bg-surface-container-lowest">
                                <td class="px-space-md py-space-sm">
                                    <div class="flex items-center gap-space-xs">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded bg-primary font-headline text-[10px] font-bold text-on-primary">
                                            {{ strtoupper(substr($comment->authorName(), 0, 2)) }}
                                        </span>
                                        <div>
                                            <div class="flex flex-wrap items-center gap-space-xs">
                                                <span class="font-semibold text-primary">{{ $comment->authorName() }}</span>
                                                <span @class([
                                                    'rounded px-1 py-0.5 text-[9px] font-bold uppercase tracking-wider',
                                                    'bg-secondary-container text-on-secondary-container' => $comment->isGuest(),
                                                    'bg-primary-container text-on-primary' => ! $comment->isGuest(),
                                                ])>
                                                    {{ $comment->isGuest() ? 'Tamu' : 'Akun' }}
                                                </span>
                                            </div>
                                            <p class="mt-0.5 text-[10px] text-outline">{{ $comment->authorEmail() ?? 'Surel tidak tersedia' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">
                                    <a href="{{ route('articles.show', $comment->post) }}" target="_blank" rel="noopener" class="font-semibold text-primary transition hover:text-secondary">
                                        {{ $comment->post?->title ?? 'Artikel dihapus' }}
                                    </a>
                                </td>
                                <td class="max-w-md px-space-md py-space-sm text-on-surface">
                                    <span class="whitespace-pre-line">{{ $comment->body }}</span>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $comment->created_at?->diffForHumans() }}</td>
                                <td class="px-space-md py-space-sm">
                                    <span @class([
                                        'inline-flex items-center gap-1 rounded px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider',
                                        'bg-secondary-container text-on-secondary-container' => $comment->status === 'pending',
                                        'bg-primary-container text-on-primary' => $comment->status === 'approved',
                                        'bg-surface-container text-on-surface-variant' => $comment->status === 'rejected',
                                    ])>
                                        <span class="material-symbols-outlined text-xs">
                                            {{ $comment->status === 'approved' ? 'check_circle' : ($comment->status === 'rejected' ? 'cancel' : 'schedule') }}
                                        </span>
                                        {{ $comment->status === 'approved' ? 'Disetujui' : ($comment->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                                    </span>
                                </td>
                                <td class="px-space-md py-space-sm">
                                    @if ($comment->status === 'pending')
                                        <div class="flex justify-end gap-space-xs">
                                            <form action="{{ route('cms.comments.approve', $comment) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded bg-primary px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-on-primary transition hover:bg-primary-container">Setujui</button>
                                            </form>
                                            <form action="{{ route('cms.comments.reject', $comment) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded border border-surface-variant px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-secondary transition hover:border-secondary hover:bg-surface-container">Tolak</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="block text-right text-[10px] uppercase tracking-wider text-outline">Selesai ditinjau</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-space-md py-space-xl text-center text-xs text-on-surface-variant">
                                    {{ $status === 'all' ? 'Belum ada komentar.' : 'Tidak ada komentar dengan status ini.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($comments->hasPages())
                <div class="border-t border-surface-variant px-space-md py-space-sm">
                    {{ $comments->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.app-layout>
