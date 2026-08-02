<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">

                    @if ($post->image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $post->image) }}"
                                 alt="{{ $post->title }}"
                                 class="w-full max-h-96 object-cover rounded-lg border border-gray-200">
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-3 mb-4 text-sm">
                        <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded-md">
                            {{ $post->category?->name }}
                        </span>

                        @if ($post->status === 'publish')
                            <span class="px-2 py-1 text-xs font-semibold text-white bg-green-600 rounded-full">Publish</span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold text-gray-600 bg-gray-200 rounded-full">Draft</span>
                        @endif

                        <span class="text-gray-500">
                            Created: {{ $post->created_at->format('d M Y H:i') }}
                        </span>

                        @if ($post->published_at)
                            <span class="text-gray-500">
                                Published: {{ $post->published_at->format('d M Y') }}
                            </span>
                        @endif
                    </div>

                    <p class="text-gray-900 leading-relaxed">
                        {{ $post->content }}
                    </p>

                    <div class="mt-6 flex items-center gap-4">
                        <a href="{{ route('posts.index') }}" class="text-gray-600 hover:text-gray-800">
                            {{ __('Back to Posts') }}
                        </a>
                        <a href="{{ route('posts.edit', $post) }}"
                           class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-400">
                            {{ __('Edit') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
