<x-layouts::app>

<div class="p-8 max-w-5xl mx-auto
            text-zinc-800 bg-neutral-100
            dark:text-zinc-200 dark:bg-neutral-900 min-h-screen">

    <h1 class="text-2xl font-semibold mb-8 text-zinc-800 dark:text-white">
        Edit Product
    </h1>

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-8">
        @csrf
        @method('PUT')

        {{-- PRODUCT INFO --}}
        <div class="p-6 rounded-xl shadow border
            bg-white border-neutral-200
            dark:bg-neutral-800 dark:border-neutral-700 space-y-4">

            <h2 class="font-semibold text-lg text-zinc-800 dark:text-white">
                Product Information
            </h2>

            <input type="text" name="name" value="{{ $product->name }}"
                   class="w-full border rounded-lg px-4 py-2
                   bg-white text-zinc-800 border-neutral-300
                   dark:bg-neutral-900 dark:text-white dark:border-neutral-700">

            <select name="type"
                class="w-full border rounded-lg px-4 py-2
                bg-white text-zinc-800 border-neutral-300
                dark:bg-neutral-900 dark:text-white dark:border-neutral-700">
                <option {{ $product->type=='andesite'?'selected':'' }}>andesite</option>
                <option {{ $product->type=='marble'?'selected':'' }}>marble</option>
                <option {{ $product->type=='limestone'?'selected':'' }}>limestone</option>
                <option {{ $product->type=='basalt'?'selected':'' }}>basalt</option>
            </select>

            <textarea name="short_description"
                class="w-full border rounded-lg px-4 py-2
                bg-white text-zinc-800 border-neutral-300
                dark:bg-neutral-900 dark:text-white dark:border-neutral-700">{{ $product->short_description }}</textarea>

            <textarea name="applications"
                class="w-full border rounded-lg px-4 py-2
                bg-white text-zinc-800 border-neutral-300
                dark:bg-neutral-900 dark:text-white dark:border-neutral-700">{{ $product->applications }}</textarea>

            <div>
                <p class="text-sm mb-2 text-zinc-500 dark:text-zinc-400">Current Main Image</p>
                <img src="{{ asset('storage/'.$product->main_image) }}"
                     class="h-32 rounded mb-3 border border-neutral-200 dark:border-neutral-700">

                <input type="file" name="main_image"
                    class="w-full border rounded-lg px-4 py-2
                    bg-white border-neutral-300
                    dark:bg-neutral-900 dark:border-neutral-700">
            </div>
        </div>

        {{-- SPECIFICATIONS --}}
        <div class="p-6 rounded-xl shadow border
            bg-white border-neutral-200
            dark:bg-neutral-800 dark:border-neutral-700 space-y-4">

            <h2 class="font-semibold text-lg text-zinc-800 dark:text-white">
                Specifications
            </h2>

            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="size" value="{{ $product->detail->size }}" placeholder="Size"
                    class="border rounded-lg px-4 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">

                <input type="text" name="thickness" value="{{ $product->detail->thickness }}" placeholder="Thickness"
                    class="border rounded-lg px-4 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">

                <input type="text" name="finish" value="{{ $product->detail->finish }}" placeholder="Finish"
                    class="border rounded-lg px-4 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">

                <input type="text" name="color" value="{{ $product->detail->color }}" placeholder="Color"
                    class="border rounded-lg px-4 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
            </div>
        </div>

        {{-- GALLERY --}}
        <div class="p-6 rounded-xl shadow border
            bg-white border-neutral-200
            dark:bg-neutral-800 dark:border-neutral-700 space-y-4">

            <h2 class="font-semibold text-lg text-zinc-800 dark:text-white">
                Gallery
            </h2>

            <div class="grid grid-cols-4 gap-4">
                @foreach($product->images as $img)
                    <div class="relative">
                        <img src="{{ asset('storage/'.$img->image_path) }}"
                             class="rounded h-24 w-full object-cover border border-neutral-200 dark:border-neutral-700">

                        <label class="absolute top-1 right-1 text-xs px-2 py-1 rounded
                            bg-white text-zinc-800 border border-neutral-300
                            dark:bg-neutral-900 dark:text-white dark:border-neutral-700">
                            <input type="checkbox" name="delete_images[]" value="{{ $img->id }}">
                            Delete
                        </label>
                    </div>
                @endforeach
            </div>

            <input type="file" name="gallery[]" multiple
                class="w-full border rounded-lg px-4 py-2 mt-4
                bg-white border-neutral-300
                dark:bg-neutral-900 dark:border-neutral-700">
        </div>

        <div class="flex justify-end">
            <button
                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-lg shadow transition">
                Update Product
            </button>
        </div>
    </form>
</div>

</x-layouts::app>
