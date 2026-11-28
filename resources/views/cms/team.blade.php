<x-layouts.app-layout>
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

            <button type="button" x-data="" @click="$dispatch('open-modal', 'tambah-anggota')" class="flex items-center gap-space-xs rounded bg-secondary px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container">
                <span class="material-symbols-outlined text-base">person_add</span>
                Tambah Anggota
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
                <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">{{ $users->count() }} Anggota</span>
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
                                <td class="px-space-md py-space-sm">
                                    <span @class([
                                        'rounded px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider',
                                        'bg-primary text-on-primary' => $user->isAdmin(),
                                        'bg-surface-container text-on-surface-variant' => ! $user->isAdmin(),
                                    ])>
                                        {{ $user->isAdmin() ? 'Admin' : 'Pembaca' }}
                                    </span>
                                </td>
                                <td class="px-space-md py-space-sm text-on-surface-variant">{{ $user->created_at?->format('d M Y') }}</td>
                                <td class="px-space-md py-space-sm">
                                    <span class="rounded bg-surface-container px-space-xs py-0.5 text-[10px] font-bold uppercase tracking-wider text-tertiary">Aktif</span>
                                </td>
                                <td class="px-space-md py-space-sm">
                                    @if ($user->is($currentUser))
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-outline">Akun Anda</span>
                                    @else
                                        <form method="POST" action="{{ route('cms.team.role', $user) }}" class="flex flex-wrap items-center gap-space-xs">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" aria-label="Peran {{ $user->name }}" class="rounded border-surface-variant bg-surface-container-lowest py-1 text-[10px] font-semibold text-on-surface focus:border-secondary focus:ring-secondary">
                                                <option value="pembaca" @selected($user->role === 'pembaca')>Pembaca</option>
                                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                            </select>
                                            <button type="submit" class="rounded bg-surface-container px-space-sm py-space-xs text-[10px] font-bold uppercase tracking-wider text-primary transition hover:bg-surface-container-high">Simpan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-surface-variant">
                                <td colspan="6" class="px-space-md py-space-lg text-center text-xs text-on-surface-variant">
                                    Belum ada anggota tim. Tambahkan anggota pertama untuk mulai bekerja sama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-ui.modal name="tambah-anggota" :show="$errors->any()" focusable>
        <form method="POST" action="{{ route('cms.team.store') }}" class="p-space-lg">
            @csrf

            <div class="mb-space-lg flex items-start justify-between gap-space-md">
                <div>
                    <h2 class="font-headline text-lg font-bold text-primary">Tambah Anggota</h2>
                    <p class="mt-space-xs text-xs text-on-surface-variant">Kata sandi awal ditetapkan oleh admin dan dapat diubah pemilik akun.</p>
                </div>
                <button type="button" @click="$dispatch('close')" aria-label="Tutup" class="text-outline transition hover:text-on-surface">
                    <span class="material-symbols-outlined text-base">close</span>
                </button>
            </div>

            <div class="space-y-space-md">
                <div>
                    <x-ui.input-label for="anggota-nama" :value="__('Nama')" />
                    <x-ui.text-input id="anggota-nama" name="name" type="text" class="mt-space-xs block w-full" :value="old('name')" required autofocus />
                    <x-ui.input-error class="mt-space-xs" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-ui.input-label for="anggota-email" :value="__('Surel')" />
                    <x-ui.text-input id="anggota-email" name="email" type="email" class="mt-space-xs block w-full" :value="old('email')" required />
                    <x-ui.input-error class="mt-space-xs" :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-ui.input-label for="anggota-role" :value="__('Peran')" />
                    <select id="anggota-role" name="role" class="mt-space-xs block w-full rounded border-surface-variant bg-surface-container-lowest py-2 text-sm text-on-surface focus:border-secondary focus:ring-secondary">
                        <option value="pembaca" @selected(old('role') === 'pembaca')>Pembaca</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                    <x-ui.input-error class="mt-space-xs" :messages="$errors->get('role')" />
                </div>

                <div class="grid gap-space-md sm:grid-cols-2">
                    <div>
                        <x-ui.input-label for="anggota-password" :value="__('Kata Sandi')" />
                        <x-ui.text-input id="anggota-password" name="password" type="password" class="mt-space-xs block w-full" required />
                        <x-ui.input-error class="mt-space-xs" :messages="$errors->get('password')" />
                    </div>
                    <div>
                        <x-ui.input-label for="anggota-password-confirmation" :value="__('Konfirmasi Kata Sandi')" />
                        <x-ui.text-input id="anggota-password-confirmation" name="password_confirmation" type="password" class="mt-space-xs block w-full" required />
                    </div>
                </div>
            </div>

            <div class="mt-space-lg flex items-center justify-end gap-space-sm border-t border-surface-variant pt-space-md">
                <x-ui.primary-button>{{ __('Simpan Anggota') }}</x-ui.primary-button>
            </div>
        </form>
    </x-ui.modal>
</x-layouts.app-layout>
