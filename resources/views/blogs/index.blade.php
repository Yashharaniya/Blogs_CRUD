<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Blogs') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- New Blog Button -->
                <a href="{{ route('blogs.create') }}" class="mb-4 inline-block py-2 px-4 bg-green-600 text-white rounded-md shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                    + New Blog
                </a>

                <!-- Blog List -->
                @foreach($blogs as $blog)
                    <div class="mb-6 p-4 border rounded-lg shadow-sm bg-white hover:shadow-lg transition duration-300 ease-in-out">
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="text-xl font-semibold text-gray-800">{{ $blog->title }}</h4>
                                <p class="text-gray-600 mt-1">{{ Str::limit($blog->description, 100) }}</p>
                                <p class="text-sm text-gray-500 mt-2">By {{ $blog->user->name }}</p>
                            </div>
                            <div class="flex space-x-2">
                                <!-- View Button -->
                                <a href="{{ route('blogs.show', $blog->id) }}" class="inline-block py-2 px-4 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    View
                                </a>
                                <!-- Edit Button -->
                                <a href="{{ route('blogs.edit', $blog->id) }}" class="inline-block py-2 px-4 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                    Edit
                                </a>
                                <!-- Delete Button -->
                                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-block py-2 px-4 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</x-app-layout>
