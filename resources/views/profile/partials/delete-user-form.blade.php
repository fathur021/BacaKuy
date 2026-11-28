<section class="space-y-space-md">
    <header>
        <h2 class="font-headline text-lg font-bold text-primary">
            {{ __('Hapus Akun') }}
        </h2>

        <p class="mt-space-xs text-xs leading-relaxed text-on-surface-variant">
            {{ __('Setelah akun dihapus, seluruh data dan sumber dayanya akan hilang permanen. Unduh data yang ingin Anda simpan terlebih dahulu.') }}
        </p>
    </header>

    <x-ui.danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Hapus Akun') }}</x-ui.danger-button>

    <x-ui.modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-space-md">
            @csrf
            @method('delete')

            <h2 class="font-headline text-lg font-bold text-primary">
                {{ __('Yakin ingin menghapus akun ini?') }}
            </h2>

            <p class="mt-space-xs text-xs leading-relaxed text-on-surface-variant">
                {{ __('Tindakan ini tidak dapat dibatalkan. Masukkan kata sandi untuk mengonfirmasi penghapusan permanen.') }}
            </p>

            <div class="mt-space-md">
                <x-ui.input-label for="password" value="{{ __('Kata Sandi') }}" class="sr-only" />

                <x-ui.text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-space-xs block w-3/4"
                    placeholder="{{ __('Kata Sandi') }}"
                />

                <x-ui.input-error :messages="$errors->userDeletion->get('password')" class="mt-space-xs" />
            </div>

            <div class="mt-space-md flex justify-end gap-space-xs">
                <x-ui.secondary-button x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-ui.secondary-button>

                <x-ui.danger-button>
                    {{ __('Hapus Akun') }}
                </x-ui.danger-button>
            </div>
        </form>
    </x-ui.modal>
</section>
