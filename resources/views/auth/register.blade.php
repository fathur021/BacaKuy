<x-guest-layout>
    <div>
        <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Langganan Redaksi</span>
        <h1 class="mt-space-xs font-headline text-3xl font-bold leading-tight text-primary sm:text-4xl">
            Bergabung dengan BacaKuy
        </h1>
        <p class="mt-space-sm text-sm leading-relaxed text-on-surface-variant">
            Daftar sebagai penulis dan ikut menyajikan jurnalisme independen untuk pembaca.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-space-lg space-y-space-md">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama')" />
            <x-text-input id="name" class="block mt-space-xs w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-space-xs" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Surel')" />
            <x-text-input id="email" class="block mt-space-xs w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-space-xs" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="block mt-space-xs w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-space-xs" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" />
            <x-text-input id="password_confirmation" class="block mt-space-xs w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-space-xs" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
            <a class="text-xs font-bold text-secondary transition hover:underline" href="{{ route('login') }}">
                {{ __('Sudah punya akun?') }}
            </a>

            <x-primary-button>
                {{ __('Daftar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
