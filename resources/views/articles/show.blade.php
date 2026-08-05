<x-public-layout :title="$post->title">

    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center gap-3 text-sm text-gray-500">
            <a href="{{ url('/') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                &larr; Kembali ke Beranda
            </a>
        </div>

        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
            {{ $post->title }}
        </h1>

        <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-gray-500">
            @if ($post->category)
                <a href="{{ url('/#kategori') }}" class="rounded-full bg-indigo-100 px-2.5 py-1 font-semibold text-indigo-700">
                    {{ $post->category->name }}
                </a>
            @endif

            <span>
                {{ ($post->published_at ?? $post->created_at)->format('d M Y') }}
            </span>
        </div>

        @if ($post->image)
            <div class="mt-8 overflow-hidden rounded-lg border border-gray-200">
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
            </div>
        @endif

        <div class="mt-8 max-w-none text-lg leading-relaxed text-gray-800">
            {!! $post->content !!}
        </div>
    </article>

</x-public-layout>
