<section>
    <header>
        <h2 class="font-headline text-lg font-bold text-primary">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-space-xs text-xs text-on-surface-variant">
            {{ __('Perbarui nama dan alamat surel yang terhubung ke akun Anda.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-space-md space-y-space-md">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nama')" />
            <x-text-input id="name" name="name" type="text" class="mt-space-xs block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-space-xs" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Alamat Surel')" />
            <x-text-input id="email" name="email" type="email" class="mt-space-xs block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-space-xs" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-space-xs text-xs text-on-surface">
                        {{ __('Alamat surel Anda belum terverifikasi.') }}

                        <button form="send-verification" class="font-bold text-secondary underline hover:no-underline">
                            {{ __('Kirim ulang tautan verifikasi.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-space-xs text-xs font-semibold text-tertiary">
                            {{ __('Tautan verifikasi baru telah dikirim.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-space-sm">
            <x-primary-button>{{ __('Simpan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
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
