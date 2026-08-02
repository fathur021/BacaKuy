<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">

                    <a href="{{ route('posts.create') }}"
                       class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-500">
                        {{ __('Create Post') }}
                    </a>

                    <table class="w-full text-sm text-left border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200">
                                <th class="py-3 px-4">#</th>
                                <th class="py-3 px-4">Title</th>
                                <th class="py-3 px-4">Image</th>
                                <th class="py-3 px-4">Category</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Created</th>
                                <th class="py-3 px-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($posts as $post)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-4 font-medium">{{ $post->title }}</td>

                                    <td class="py-3 px-4">
                                        @if ($post->image)
                                            <img src="{{ asset('storage/' . $post->image) }}"
                                                 alt="{{ $post->title }}"
                                                 class="h-10 w-14 object-cover rounded">
                                        @else
                                            <span class="text-gray-400">No image</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-gray-600">{{ $post->category?->name }}</td>

                                    <td class="py-3 px-4">
                                        @if ($post->status === 'publish')
                                            <span class="px-2 py-1 text-xs font-semibold text-white bg-green-600 rounded-full">Publish</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold text-gray-600 bg-gray-200 rounded-full">Draft</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-gray-500">{{ $post->created_at->format('d M Y H:i') }}</td>

                                    <td class="py-3 px-4">
                                        <a href="{{ route('posts.show', $post) }}"
                                           class="inline-block px-3 py-1 text-xs font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-500">
                                            View
                                        </a>

                                        <a href="{{ route('posts.edit', $post) }}"
                                           class="inline-block ml-1 px-3 py-1 text-xs font-semibold text-white bg-yellow-500 rounded-md hover:bg-yellow-400">
                                            Edit
                                        </a>

                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline ml-1"
                                              onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-block px-3 py-1 text-xs font-semibold text-white bg-red-600 rounded-md hover:bg-red-500">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">{{ __('No posts found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
