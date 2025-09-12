<x-layouts.dashboard>
    <div class="bg-white p-6 rounded-lg shadow-md mb-8 max-w-3xl mx-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-800">Edit Post</h2>
        <form class="space-y-6" method="POST" action="/dashboard/posts/{{ $post->id }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                <input value="{{ old('title', $post->title) }}" type="text" id="title" name="title"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                @error('title')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">Category <span class="text-red-500">*</span></label>
                <select id="category_id" name="category_id"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 bg-white focus:ring-blue-500 focus:border-blue-500">
                    <option value="" disabled>Select Category</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->title }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Thumbnail --}}
            <div>
                <label for="thumbnail_path" class="block text-sm font-medium text-gray-700">Thumbnail</label>
                <input type="file" id="thumbnail_path" name="thumbnail_path"
                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('thumbnail_path')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                @if ($post->thumbnail_path)
                    <div class="mt-4">
                        <p class="text-sm text-gray-500 mb-2">Current Thumbnail:</p>
                        <img src="{{ asset('storage/' . $post->thumbnail_path) }}" alt="Current Thumbnail" class="w-48 h-auto rounded-md">
                    </div>
                @endif
            </div>

            {{-- Content --}}
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700">Content <span class="text-red-500">*</span></label>
                <textarea id="content" name="content" rows="10"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">{{ old('content', $post->content) }}</textarea>
                @error('content')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Publish Checkbox --}}
            <div class="flex items-center">
                <input type="hidden" name="is_published" value="0">
                <input id="is_published" name="is_published" type="checkbox" value="1"
                    {{ old('is_published', $post->is_published) ? 'checked' : '' }}
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label for="is_published" class="ml-2 block text-sm text-gray-900">Publish Post</label>
            </div>

            {{-- Submit Button --}}
            <div class="text-right">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md">
                    Update Post
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
