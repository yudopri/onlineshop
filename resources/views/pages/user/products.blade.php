<x-layouts::appuser :title="__('Products')">
<section class="min-h-screen bg-neutral-100 py-16">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
      <ol class="inline-flex items-center space-x-1 text-zinc-500">
        <li><a href="/" class="hover:text-zinc-900">Home</a></li>
        <li>/</li>
        <li class="text-zinc-900 font-medium">Products</li>
      </ol>
    </nav>

    <h1 class="text-4xl font-bold text-center mb-12">
      Our Full Product Range
    </h1>

    <!-- FILTER -->
    <form method="GET" class="flex flex-col sm:flex-row justify-between mb-8 gap-4">
      <div>
        <label class="mr-2 font-medium">Filter by Type:</label>
        <select name="type" onchange="this.form.submit()" class="border rounded px-3 py-2">
          <option value="">All Types</option>
          @foreach(['andesite','marble','limestone','basalt'] as $type)
            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
              {{ ucfirst($type) }}
            </option>
          @endforeach
        </select>
      </div>
    </form>

    <!-- PRODUCTS GRID -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
      @forelse($products as $product)
      <div class="bg-white rounded-xl p-6 shadow hover:shadow-lg transition">

        <img src="{{ $product->primaryImage ? asset('storage/'.$product->primaryImage->image_path) : 'https://via.placeholder.com/300x200' }}"
             class="w-full h-40 object-cover rounded-md mb-4">

        <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
        <p class="mt-2 text-sm text-zinc-400">
            {{ $product->short_description }}
        </p>

        <a href="{{ route('products.show', $product->slug) }}"
           class="mt-3 inline-block text-emerald-600 hover:underline">
           View Details →
        </a>
      </div>
      @empty
        <p class="col-span-4 text-center text-zinc-500">No products found.</p>
      @endforelse
    </div>

    <!-- PAGINATION -->
    <div class="mt-12 flex justify-center">
      {{ $products->links() }}
    </div>

  </div>
</section>
</x-layouts::appuser>
