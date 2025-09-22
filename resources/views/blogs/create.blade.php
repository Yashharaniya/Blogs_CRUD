<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ isset($blog) ? 'Edit Blog' : 'Create Blog' }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <form action="{{ isset($blog) ? route('blogs.update', $blog->id) : route('blogs.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($blog)) 
                        @method('PUT') 
                    @endif

                    <!-- Title Field -->
                    <div class="mb-6">
                        <label for="title" class="block text-lg font-medium text-gray-700">Blog Title</label>
                        <input type="text" name="title" id="title" class="mt-2 w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('title', $blog->title ?? '') }}" placeholder="Enter the blog title" required>
                        @error('title') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Description Field -->
                    <div class="mb-6">
                        <label for="description" class="block text-lg font-medium text-gray-700">Blog Description</label>
                        <textarea name="description" id="description" rows="4" class="mt-2 w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Enter a short description" required>{{ old('description', $blog->description ?? '') }}</textarea>
                        @error('description') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Tags Field -->
                    <div class="mb-6">
                        <label for="tags" class="block text-lg font-medium text-gray-700">Tags</label>
                        <select name="tags[]" id="tags" class="mt-2 w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" multiple>
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" 
                                    @if(isset($blog) && $blog->tags->contains($tag->id)) selected @endif>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('tags') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Images Upload -->
                    <div class="mb-6">
                        <label for="images" class="block text-lg font-medium text-gray-700">Upload Images</label>
                        <input type="file" name="images[]" id="images" class="mt-2 w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" multiple>
                        @error('images') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Links Section -->
                    <div id="links-wrapper" class="mb-6">
                        <h5 class="text-lg font-medium text-gray-700">Links</h5>
                        @if(isset($blog) && $blog->links->count() > 0)
                            @foreach($blog->links as $index => $link)
                                <div class="link-row mb-4">
                                    <input type="text" name="links[{{ $index }}][title]" 
                                           value="{{ old("links.$index.title", $link->title) }}" 
                                           placeholder="Link Title" class="mt-2 w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2" required>
                                    <input type="url" name="links[{{ $index }}][url]" 
                                           value="{{ old("links.$index.url", $link->url) }}" 
                                           placeholder="Link URL" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                            @endforeach
                        @else
                            <div class="link-row mb-4">
                                <input type="text" name="links[0][title]" placeholder="Link Title" 
                                       class="mt-2 w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2" required>
                                <input type="url" name="links[0][url]" placeholder="Link URL" 
                                       class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>
                        @endif
                    </div>
                    <button type="button" onclick="addLinkRow()" class="btn btn-sm btn-secondary mt-4 text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-md px-4 py-2">+ Add More Links</button>

                    <!-- Submit Button -->
                    <div class="mt-6">
                        <button type="submit" class="w-full py-3 bg-green-600 text-white font-semibold rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let linkIndex = {{ isset($blog) ? $blog->links->count() : 1 }};
        
        function addLinkRow() {
            let html = `
                <div class="link-row mb-4">
                    <input type="text" name="links[${linkIndex}][title]" placeholder="Link Title" class="mt-2 w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2" required>
                    <input type="url" name="links[${linkIndex}][url]" placeholder="Link URL" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
            `;
            document.getElementById('links-wrapper').insertAdjacentHTML('beforeend', html);
            linkIndex++;
        }
    </script>
</x-app-layout>
