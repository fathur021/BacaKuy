<x-public-layout :title="$category->name">

    <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
            &larr; Kembali ke Beranda
        </a>

        <div class="mt-4">
            <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                {{ $category->name }}
            </h1>
            <p class="mt-2 text-gray-600">
                {{ $posts->count() }} artikel dalam kategori ini
            </p>
        </div>

        @if ($posts->isEmpty())
            <div class="mt-12 rounded-lg border border-dashed border-gray-300 bg-white p-12 text-center">
                <p class="text-lg font-semibold text-gray-900">Belum ada artikel di kategori ini</p>
                <p class="mt-1 text-sm text-gray-500">Tunggu artikel terbaru dari tim kami.</p>
            </div>
        @else
            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2">
                @foreach ($posts as $post)
                    <a href="{{ route('articles.show', $post) }}" class="group flex flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="h-40 overflow-hidden bg-gray-100">
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-600 to-indigo-900">
                                    <svg class="h-10 w-10 text-indigo-300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="text-lg font-bold leading-snug text-gray-900 group-hover:text-indigo-600">
                                {{ $post->title }}
                            </h2>
                            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-600">
                                {{ Str::limit(strip_tags($post->content), 150) }}
                            </p>
                            <span class="mt-4 text-sm font-semibold text-indigo-600 group-hover:text-indigo-500">
                                Baca selengkapnya &rarr;
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

</x-public-layout>
