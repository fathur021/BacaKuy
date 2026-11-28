<x-layouts.app-layout>
    <div class="py-space-xl">
        <div class="mx-auto max-w-4xl space-y-space-lg">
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
    </div>
</x-layouts.app-layout>
