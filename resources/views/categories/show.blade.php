<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">

                    <p class="text-sm text-gray-500 mb-4">
                        {{ __('Created') }}: {{ $category->created_at->format('d M Y H:i') }}
                    </p>

                    <h2 class="text-xl font-semibold text-gray-900">{{ $category->name }}</h2>
                    <p class="text-gray-600">Slug: {{ $category->slug }}</p>

                    <div class="mt-6">
                        <a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-gray-800">
                            {{ __('Back to Categories') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
