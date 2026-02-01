<x-layouts::app>

<div class="p-8 min-h-screen 
            bg-neutral-100 text-zinc-800
            dark:bg-neutral-900 dark:text-zinc-200">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-800 dark:text-white">
                Product Management
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                Manage all natural stone products
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-lg shadow transition">
            + Add Product
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-lg
            bg-emerald-100 text-emerald-700
            dark:bg-emerald-600/10 dark:text-emerald-400 dark:border dark:border-emerald-600/30">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table Card -->
    <div class="rounded-xl shadow overflow-hidden border
        bg-white border-neutral-200
        dark:bg-neutral-800 dark:border-neutral-700">

        <table class="w-full text-sm text-left">
            <thead class="uppercase text-xs tracking-wider
                bg-neutral-100 text-zinc-600
                dark:bg-neutral-700 dark:text-zinc-400">
                <tr>
                    <th class="px-6 py-4">Image</th>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Type</th>
                    <th class="px-6 py-4">Finish</th>
                    <th class="px-6 py-4">Stock</th>
                    <th class="px-6 py-4 text-center">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse($products as $product)
                <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-700/40 transition">
                    <td class="px-6 py-4">
                        <img src="{{ asset('storage/'.$product->main_image) }}"
                             class="w-14 h-14 object-cover rounded-md border border-neutral-200 dark:border-neutral-600">
                    </td>

                    <td class="px-6 py-4 font-medium text-zinc-800 dark:text-white">
                        {{ $product->name }}
                    </td>

                    <td class="px-6 py-4 capitalize text-zinc-600 dark:text-zinc-400">
                        {{ $product->type }}
                    </td>

                    <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                        {{ $product->detail->finish ?? '-' }}
                    </td>

                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full
                            bg-emerald-100 text-emerald-700
                            dark:bg-emerald-600/10 dark:text-emerald-400 dark:border dark:border-emerald-600/30">
                            {{ $product->stock ?? 'Available' }}
                        </span>
                    </td>

                    <td class="px-6 py-4 flex justify-center gap-4 text-sm">
                        <a href="{{ route('admin.products.show', $product->slug) }}"
                           class="text-emerald-600 dark:text-emerald-400 hover:underline">View</a>

                        <a href="{{ route('admin.products.edit', $product->id) }}"
                           class="text-yellow-600 dark:text-yellow-400 hover:underline">Edit</a>

                        <form action="{{ route('admin.products.destroy', $product->id) }}"
                              method="POST" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-zinc-500 dark:text-zinc-400">
                        No products found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8 text-zinc-600 dark:text-zinc-400">
        {{ $products->links() }}
    </div>

</div>

</x-layouts::app>
