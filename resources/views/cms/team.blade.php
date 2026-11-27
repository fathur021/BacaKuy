<x-app-layout>
    <div class="mx-auto w-full max-w-[1400px]">
        <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
            <div>
                <p class="mb-space-xs flex items-center gap-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">
                    <span class="material-symbols-outlined text-sm">group</span>
                    Interaksi &amp; Tim / Manajemen Tim
                </p>
                <h1 class="font-headline text-3xl font-bold text-primary">Manajemen Tim</h1>
                <p class="mt-space-xs text-xs text-on-surface-variant">Kelola wartawan, editor, dan kontributor yang terhubung ke redaksi.</p>
            </div>

            <button type="button" class="flex items-center gap-space-xs rounded bg-secondary px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                <span class="material-symbols-outlined text-base">person_add</span>
                Undang Anggota
            </button>
        </div>

        <div class="mb-space-lg grid grid-cols-1 gap-space-md sm:grid-cols-3">
            <div class="rounded border-l-2 border-secondary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Total Anggota</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">{{ $users->count() }}</p>
            </div>
            <div class="rounded border-l-2 border-primary bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Status Akun</p>
                <p class="mt-space-xs font-headline text-2xl font-bold text-primary">Aktif</p>
            </div>
            <div class="rounded border-l-2 border-outline bg-surface-container-lowest p-space-md shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Bergabung Terbaru</p>
                <p class="mt-space-xs truncate font-headline text-lg font-bold text-primary">{{ $users->first()?->name ?? '-' }}</p>
            </div>
        </div>

        <div class="rounded bg-surface-container-lowest shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-space-sm border-b border-surface-variant p-space-md">
                <div>
                    <h2 class="font-headline text-base font-bold text-primary">Daftar Kontributor</h2>
                    <p class="mt-0.5 text-[11px] text-on-surface-variant">Semua akun dapat mengakses meja redaksi sesuai haknya.</p>
                </div>
                <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">Tim BacaKuy</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-container-low text-[10px] uppercase tracking-wider text-on-surface-variant">
                        <tr>
                            <th class="px-space-md py-space-sm">Anggota</th>
                            <th class="px-space-md py-space-sm">Email</th>
                            <th class="px-space-md py-space-sm">Peran</th>
                            <th class="px-space-md py-space-sm">Bergabung</th>
                            <th class="px-space-md py-space-sm">Status</th>
                            <th class="px-space-md py-space-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-t border-surface-variant">
                                <td class="px-space-md py-space-sm">
                                    <div class="flex items-center gap-space-sm">
                                        <span class="flex h-8 w-8 items-center justify-center rounded bg-primary text-[11px] font-bold text-on-primary">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-primary">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">Kontributor</td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $user->created_at?->format('d M Y') }}</td>
                                <td class="px-space-md py-space-sm">
                                    <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-tertiary">Aktif</span>
                                </td>
                                <td class="px-space-md py-space-sm">
                                    <button type="button" class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-primary transition hover:bg-surface-container-high">Kelola</button>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-surface-variant">
                                <td colspan="6" class="px-space-md py-space-lg text-center text-xs text-on-surface-variant">
                                    Belum ada anggota tim. Undang kontributor pertama untuk mulai bekerja sama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
