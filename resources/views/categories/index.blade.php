<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">

                    <a href="{{ route('categories.create') }}"
                       class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-500">
                        {{ __('Create Category') }}
                    </a>

                    <table class="w-full text-sm text-left border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200">
                                <th class="py-3 px-4">#</th>
                                <th class="py-3 px-4">Name</th>
                                <th class="py-3 px-4">Slug</th>
                                <th class="py-3 px-4">Created</th>
                                <th class="py-3 px-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-4 font-medium">{{ $category->name }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $category->slug }}</td>
                                    <td class="py-3 px-4 text-gray-500">{{ $category->created_at->format('d M Y H:i') }}</td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('categories.show', $category) }}"
                                           class="inline-block px-3 py-1 text-xs font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-500">
                                            View
                                        </a>
                                        <a href="{{ route('categories.edit', $category) }}"
                                           class="inline-block ml-1 px-3 py-1 text-xs font-semibold text-white bg-yellow-500 rounded-md hover:bg-yellow-400">
                                            Edit
                                        </a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline ml-1"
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
                                    <td colspan="5" class="py-4 text-center text-gray-500">{{ __('No categories found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
