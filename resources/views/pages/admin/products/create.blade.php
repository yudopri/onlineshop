<x-layouts::app>

<div class="p-8 max-w-5xl mx-auto
            text-zinc-800 bg-neutral-100
            dark:text-zinc-200 dark:bg-neutral-900 min-h-screen">

    <h1 class="text-2xl font-semibold mb-8 text-zinc-800 dark:text-white">
        Add New Product
    </h1>

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-8">
        @csrf

        <!-- PRODUCT INFO -->
        <div class="p-6 rounded-xl shadow border
            bg-white border-neutral-200
            dark:bg-neutral-800 dark:border-neutral-700 space-y-4">

            <h2 class="font-semibold text-lg text-zinc-800 dark:text-white">
                Product Information
            </h2>

            <div>
                <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Product Name</label>
                <input type="text" name="name" required
                    class="w-full border rounded-lg px-4 py-2
                    bg-white text-zinc-800 border-neutral-300
                    dark:bg-neutral-900 dark:text-white dark:border-neutral-700">
            </div>

            <div>
                <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Type</label>
                <select name="type"
                    class="w-full border rounded-lg px-4 py-2
                    bg-white text-zinc-800 border-neutral-300
                    dark:bg-neutral-900 dark:text-white dark:border-neutral-700">
                    <option value="andesite">Andesite</option>
                    <option value="marble">Marble</option>
                    <option value="limestone">Limestone</option>
                    <option value="basalt">Basalt</option>
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Short Description</label>
                <textarea name="short_description"
                    class="w-full border rounded-lg px-4 py-2
                    bg-white text-zinc-800 border-neutral-300
                    dark:bg-neutral-900 dark:text-white dark:border-neutral-700"></textarea>
            </div>

            <div>
                <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Applications</label>
                <textarea name="applications"
                    class="w-full border rounded-lg px-4 py-2
                    bg-white text-zinc-800 border-neutral-300
                    dark:bg-neutral-900 dark:text-white dark:border-neutral-700"></textarea>
            </div>

            <div>
                <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Main Image</label>
                <input type="file" name="main_image"
                    class="w-full border rounded-lg px-4 py-2
                    bg-white border-neutral-300
                    dark:bg-neutral-900 dark:border-neutral-700">
            </div>
        </div>

        <!-- SPECIFICATIONS -->
        <div class="p-6 rounded-xl shadow border
            bg-white border-neutral-200
            dark:bg-neutral-800 dark:border-neutral-700 space-y-4">

            <h2 class="font-semibold text-lg text-zinc-800 dark:text-white">
                Specifications
            </h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Size</label>
                    <input type="text" name="size"
                        class="w-full border rounded-lg px-4 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                </div>

                <div>
                    <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Thickness</label>
                    <input type="text" name="thickness"
                        class="w-full border rounded-lg px-4 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                </div>

                <div>
                    <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Finish</label>
                    <input type="text" name="finish"
                        class="w-full border rounded-lg px-4 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                </div>

                <div>
                    <label class="block text-sm mb-1 text-zinc-600 dark:text-zinc-400">Color</label>
                    <input type="text" name="color"
                        class="w-full border rounded-lg px-4 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                </div>
            </div>
        </div>

        <!-- GALLERY -->
        <div class="p-6 rounded-xl shadow border
            bg-white border-neutral-200
            dark:bg-neutral-800 dark:border-neutral-700 space-y-4">

            <h2 class="font-semibold text-lg text-zinc-800 dark:text-white">
                Gallery Images
            </h2>

            <input type="file" name="gallery[]" multiple
                class="w-full border rounded-lg px-4 py-2
                bg-white border-neutral-300
                dark:bg-neutral-900 dark:border-neutral-700">

            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                You can upload multiple images
            </p>
        </div>

        <!-- SUBMIT -->
        <div class="flex justify-end">
            <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-lg shadow transition">
                Save Product
            </button>
        </div>

    </form>
</div>

</x-layouts::app>
