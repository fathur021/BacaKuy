<x-layouts.public-layout :title="'Profil Saya — BacaKuy'">
    <section class="mx-auto max-w-4xl px-space-md py-space-xl sm:px-space-lg">
        <div class="mb-space-lg">
            <p class="mb-space-xs text-[10px] font-bold uppercase tracking-widest text-secondary">Akun Pembaca</p>
            <h1 class="font-headline text-3xl font-bold text-primary">Profil Saya</h1>
            <p class="mt-space-xs text-xs text-on-surface-variant">Kelola nama, surel, dan kata sandi akun BacaKuy Anda.</p>
        </div>

        <div class="space-y-space-lg">
            <div class="rounded bg-surface-container-lowest p-space-md shadow-sm sm:p-space-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="rounded bg-surface-container-lowest p-space-md shadow-sm sm:p-space-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="rounded bg-surface-container-lowest p-space-md shadow-sm sm:p-space-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </section>
</x-layouts.public-layout>
