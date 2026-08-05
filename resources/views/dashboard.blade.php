<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Selamat datang, {{ Auth::user()->name }}!</h1>
                    <p class="mt-1 text-sm text-gray-500">Kelola artikel dan kategori kamu dari sini.</p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('posts.create') }}"
                       class="inline-block px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-500">
                        + Tulis Artikel
                    </a>
                    <a href="{{ route('categories.create') }}"
                       class="inline-block px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-700">
                        + Buat Kategori
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="bg-white shadow-sm rounded-lg p-6 border-l-4 border-indigo-500">
                    <p class="text-sm text-gray-500">Total Post</p>
                    <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ $stats['total'] }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">Post Publish</p>
                    <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ $stats['publish'] }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 border-l-4 border-yellow-500">
                    <p class="text-sm text-gray-500">Post Draft</p>
                    <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ $stats['draft'] }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 border-l-4 border-gray-500">
                    <p class="text-sm text-gray-500">Kategori</p>
                    <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ $stats['categories'] }}</p>
                </div>
            </div>

            <div class="mt-6 bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-900">Artikel Terbaru</h2>
                        <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                            Lihat semua &rarr;
                        </a>
                    </div>

                    <table class="w-full text-sm text-left border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200">
                                <th class="py-3 px-4">#</th>
                                <th class="py-3 px-4">Title</th>
                                <th class="py-3 px-4">Category</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Created</th>
                                <th class="py-3 px-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestPosts as $post)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-4 font-medium">{{ $post->title }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $post->category?->name ?? '-' }}</td>
                                    <td class="py-3 px-4">
                                        @if ($post->status === 'publish')
                                            <span class="px-2 py-1 text-xs font-semibold text-white bg-green-600 rounded-full">Publish</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold text-gray-600 bg-gray-200 rounded-full">Draft</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-gray-500">{{ $post->created_at->format('d M Y H:i') }}</td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('articles.show', $post) }}"
                                           class="inline-block px-3 py-1 text-xs font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-500">
                                            View
                                        </a>
                                        <a href="{{ route('posts.edit', $post) }}"
                                           class="inline-block ml-1 px-3 py-1 text-xs font-semibold text-white bg-yellow-500 rounded-md hover:bg-yellow-400">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-gray-500">Belum ada artikel. Klik "Tulis Artikel" untuk membuat yang pertama!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
