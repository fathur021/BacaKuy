<section>
    <header>
        <h2 class="font-headline text-lg font-bold text-primary">
            {{ __('Perbarui Kata Sandi') }}
        </h2>

        <p class="mt-space-xs text-xs text-on-surface-variant">
            {{ __('Gunakan kata sandi yang panjang dan acak agar akun tetap aman.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-space-md space-y-space-md">
        @csrf
        @method('put')

        <div>
            <x-ui.input-label for="update_password_current_password" :value="__('Kata Sandi Saat Ini')" />
            <x-ui.text-input id="update_password_current_password" name="current_password" type="password" class="mt-space-xs block w-full" autocomplete="current-password" />
            <x-ui.input-error :messages="$errors->updatePassword->get('current_password')" class="mt-space-xs" />
        </div>

        <div>
            <x-ui.input-label for="update_password_password" :value="__('Kata Sandi Baru')" />
            <x-ui.text-input id="update_password_password" name="password" type="password" class="mt-space-xs block w-full" autocomplete="new-password" />
            <x-ui.input-error :messages="$errors->updatePassword->get('password')" class="mt-space-xs" />
        </div>

        <div>
            <x-ui.input-label for="update_password_password_confirmation" :value="__('Konfirmasi Kata Sandi')" />
            <x-ui.text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-space-xs block w-full" autocomplete="new-password" />
            <x-ui.input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-space-xs" />
        </div>

        <div class="flex items-center gap-space-sm">
            <x-ui.primary-button>{{ __('Simpan') }}</x-ui.primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-semibold text-tertiary"
                >{{ __('Tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>
