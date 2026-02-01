<x-layouts::appuser :title="$product->name">
<section class="min-h-screen bg-neutral-100 py-16">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
      <ol class="inline-flex items-center space-x-1 text-zinc-500">
        <li><a href="/" class="hover:text-zinc-900">Home</a></li>
        <li>/</li>
        <li><a href="{{ route('products.index') }}" class="hover:text-zinc-900">Products</a></li>
        <li>/</li>
        <li class="text-zinc-900 font-medium">{{ $product->name }}</li>
      </ol>
    </nav>

    <div class="grid lg:grid-cols-2 gap-12">

      <!-- LEFT: IMAGES -->
      <div class="space-y-4">
        {{-- Primary Image --}}
        <img src="{{ $product->primaryImage ? asset('storage/'.$product->primaryImage->image_path) : 'https://via.placeholder.com/600x400?text=No+Image' }}"
             alt="{{ $product->name }}"
             class="w-full h-96 object-cover rounded-lg shadow">

        {{-- Thumbnails --}}
        @if($product->images->count() > 1)
        <div class="flex gap-4 flex-wrap">
          @foreach($product->images as $img)
            <img src="{{ asset('storage/'.$img->image_path) }}"
                 class="w-24 h-24 object-cover rounded-md cursor-pointer hover:ring-emerald-500 ring-2 transition">
          @endforeach
        </div>
        @endif
      </div>

      <!-- RIGHT: INFO -->
      <div>
        <h1 class="text-4xl font-bold mb-4">{{ $product->name }}</h1>
        <p class="text-zinc-500 mb-6">{{ $product->short_description }}</p>

        <!-- SPECIFICATIONS -->
        <div class="mb-6">
          <h2 class="font-semibold text-lg mb-2">Specifications:</h2>
          <ul class="list-disc list-inside text-zinc-500">
            <li>Size: {{ $product->detail->size ?? '-' }}</li>
            <li>Thickness: {{ $product->detail->thickness ?? '-' }}</li>
            <li>Finish: {{ $product->detail->finish ?? '-' }}</li>
            <li>Color: {{ $product->detail->color ?? '-' }}</li>
          </ul>
        </div>

        <!-- APPLICATIONS -->
        <div class="mb-6">
          <h2 class="font-semibold text-lg mb-2">Applications:</h2>
          <p class="text-zinc-500">{{ $product->applications ?? '-' }}</p>
        </div>

        <!-- CTA -->
        <div class="flex gap-4 mt-6">
          <a href="#contact"
             class="px-6 py-3 bg-emerald-600 text-white rounded-md font-semibold hover:bg-emerald-500">
            Request Quote
          </a>
          <a href="{{ route('products.index') }}"
             class="px-6 py-3 border border-zinc-600 rounded-md hover:bg-zinc-800 hover:text-white">
            Back to Products
          </a>
        </div>
      </div>
    </div>

    <!-- RELATED PRODUCTS -->
    <div class="mt-16">
      <h2 class="text-2xl font-semibold mb-6">Related Products</h2>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($relatedProducts as $related)
        <div class="bg-white rounded-xl p-4 shadow hover:shadow-lg transition">
          <img src="{{ $related->primaryImage ? asset('storage/'.$related->primaryImage->image_path) : 'https://via.placeholder.com/300x200' }}"
               class="w-full h-40 object-cover rounded-md mb-2">
          <h3 class="font-semibold">{{ $related->name }}</h3>
          <a href="{{ route('products.show', $related->slug) }}"
             class="text-emerald-600 hover:underline text-sm mt-1 inline-block">
            View Details
          </a>
        </div>
        @endforeach
      </div>
    </div>

  </div>
</section>
</x-layouts::appuser>
