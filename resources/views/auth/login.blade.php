<x-layouts.guest-layout>
    <div>
        <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Area Redaksi</span>
        <h1 class="mt-space-xs font-headline text-3xl font-bold leading-tight text-primary sm:text-4xl">
            Masuk ke BacaKuy
        </h1>
        <p class="mt-space-sm text-sm leading-relaxed text-on-surface-variant">
            Kelola naskah, tinjau artikel, dan teruskan kerja redaksi dari satu ruang kerja.
        </p>
    </div>

    <!-- Session Status -->
    <x-ui.auth-session-status class="mb-space-md" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-space-lg space-y-space-md">
        @csrf

        <!-- Email Address -->
        <div>
            <x-ui.input-label for="email" :value="__('Surel')" />
            <x-ui.text-input id="email" class="block mt-space-xs w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-ui.input-error :messages="$errors->get('email')" class="mt-space-xs" />
        </div>

        <!-- Password -->
        <div>
            <x-ui.input-label for="password" :value="__('Kata Sandi')" />
            <x-ui.text-input id="password" class="block mt-space-xs w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-ui.input-error :messages="$errors->get('password')" class="mt-space-xs" />
        </div>

        <!-- Remember Me -->
        <div class="block">
            <label for="remember_me" class="inline-flex items-center gap-space-xs">
                <input id="remember_me" type="checkbox" class="rounded border-surface-variant text-secondary shadow-sm focus:ring-secondary" name="remember">
                <span class="text-xs text-on-surface-variant">{{ __('Ingat saya') }}</span>
            </label>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
            @if (Route::has('password.request'))
                <a class="text-xs font-bold text-secondary transition hover:underline" href="{{ route('password.request') }}">
                    {{ __('Lupa kata sandi?') }}
                </a>
            @endif

            <x-ui.primary-button>
                {{ __('Masuk') }}
            </x-ui.primary-button>
        </div>
    </form>
</x-layouts.guest-layout>
