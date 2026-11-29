<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    @foreach([
        'cover_image' => ['Blog cover (with text)', 'Shown on All Blogs and individual blog pages.'],
        'homepage_image' => ['Homepage image (without text)', 'Shown in the homepage blog section.'],
    ] as $field => [$label, $description])
        <div>
            <label for="{{ $field }}" class="block font-semibold text-xs sm:text-sm text-gray-700 mb-1">
                {{ $label }}
                @if(!$post)
                    <span class="text-red-500">*</span>
                @endif
            </label>
            <p id="{{ $field }}-help" class="mb-2 text-xs text-gray-500">{{ $description }} JPEG, PNG or WebP, up to 2 MB.</p>

            @if($post?->{$field})
                <img src="{{ $field === 'cover_image' ? $post->coverImageUrl() : $post->homepageImageUrl() }}" alt="Current {{ $label }}" class="mb-3 h-20 w-auto rounded-md border border-gray-300">
            @endif

            <input type="file" id="{{ $field }}" name="{{ $field }}" accept="image/jpeg,image/png,image/webp"
                aria-describedby="{{ $field }}-help" onchange="previewImage(this)" @required(!$post)
                class="block w-full text-xs sm:text-sm text-gray-500 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            @error($field)
                <p class="text-xs text-red-600 mt-1.5 font-medium">{{ $message }}</p>
            @enderror

            <img id="{{ $field }}-preview" alt="{{ $label }} preview" class="hidden mt-3 max-h-48 w-auto rounded-lg border border-gray-200">
        </div>
    @endforeach
</div>
