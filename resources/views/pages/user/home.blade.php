<x-layouts::appuser :title="__('Home')">
    {{-- section --}}
    {{-- NAVBAR --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-b from-stone-900 via-neutral-900 to-black text-white shadow-md shadow-black/20">
        <div class="max-w-7xl mx-auto h-16 px-6 flex items-center justify-between">
            <span class="font-bold">AppUser</span>

            <div class="flex gap-6 text-sm font-medium">
                <a href="#home" class="hover:text-accent">Home</a>
                <a href="#about" class="hover:text-accent">About</a>
                <a href="#services" class="hover:text-accent">Services</a>
                <a href="#products" class="hover:text-accent">Products</a>
                <a href="#contact" class="hover:text-accent">Contact</a>
            </div>
        </div>
    </nav>
    {{-- HOME --}}
 <section id="home" class="relative min-h-screen flex items-center justify-center text-center px-6 pt-32
                bg-gradient-to-b from-stone-900 via-neutral-900 to-black">

  <!-- Subtle stone texture -->
  <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/asfalt-dark.png')] opacity-25"></div>

  <div class="relative max-w-3xl">
    <h1 class="text-5xl sm:text-6xl font-semibold leading-tight">
      Premium Natural Stone<br>
      <span class="text-emerald-400">From Indonesia to the World</span>
    </h1>

    <p class="mt-6 text-lg text-zinc-400">
      Trusted exporter of Andesite, Marble, Limestone, and Basalt.
      High quality quarry supply with international export standards.
    </p>

    <div class="mt-10 flex justify-center gap-6">
      <a href="#products"
         class="px-6 py-3 bg-emerald-600 rounded-md font-semibold hover:bg-emerald-500">
        View Products
      </a>
      <a href="#contact"
         class="px-6 py-3 border border-zinc-600 rounded-md hover:bg-zinc-800">
        Contact Us
      </a>
    </div>
  </div>
</section>


    {{-- ABOUT --}}
    <section id="about" class="py-24 bg-neutral-300">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
    <div>
      <h2 class="text-3xl font-semibold mb-4">About Our Company</h2>
      <p class="text-zinc-400 leading-relaxed">
        We are an Indonesian natural stone exporter supplying premium stones
        for residential, commercial, and infrastructure projects worldwide.
        With strict quality control and reliable logistics, we ensure
        consistency and durability in every shipment.
      </p>
    </div>
    <div class="h-64 bg-zinc-800 rounded-xl"></div>
  </div>
</section>

    {{-- SERVICES --}}
    
<section id="services" class="py-24">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-semibold text-center mb-12">Services</h2>
    <div class="grid md:grid-cols-4 gap-8 text-center">
      <div>
        <h4 class="font-semibold">Quarry Selection</h4>
        <p class="text-sm text-zinc-400 mt-2">Premium raw material sourcing</p>
      </div>
      <div>
        <h4 class="font-semibold">Processing</h4>
        <p class="text-sm text-zinc-400 mt-2">Cutting & finishing</p>
      </div>
      <div>
        <h4 class="font-semibold">Quality Control</h4>
        <p class="text-sm text-zinc-400 mt-2">International standards</p>
      </div>
      <div>
        <h4 class="font-semibold">Worldwide Shipping</h4>
        <p class="text-sm text-zinc-400 mt-2">Safe & on-time delivery</p>
      </div>
    </div>
  </div>
</section>
{{-- PRODUCTS PREVIEW --}}
<section id="products" class="py-24 bg-neutral-200">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-semibold text-center mb-12">Our Products</h2>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

      @forelse($products as $product)
      <div class="group bg-white rounded-xl overflow-hidden shadow hover:shadow-xl transition duration-300">

        <div class="relative overflow-hidden">
          <img src="{{ $product->primaryImage ? asset('storage/'.$product->primaryImage->image_path) : 'https://via.placeholder.com/400x300' }}"
               class="w-full h-48 object-cover group-hover:scale-105 transition duration-500">
        </div>

        <div class="p-5">
          <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
          <p class="mt-2 text-sm text-zinc-500 line-clamp-2">
            {{ $product->short_description }}
          </p>

          <a href="{{ route('products.show', $product->slug) }}"
             class="mt-4 inline-block text-emerald-600 font-medium hover:underline">
             View Details →
          </a>
        </div>
      </div>
      @empty
        <p class="col-span-4 text-center text-zinc-500">Products coming soon.</p>
      @endforelse

    </div>

    <div class="mt-12 text-center">
      <a href="{{ route('products.index') }}"
         class="px-8 py-3 bg-emerald-600 text-white rounded-md font-semibold hover:bg-emerald-500">
        See All Products
      </a>
    </div>

  </div>
</section>


    {{-- CONTACT --}}
    <section id="contact" class="py-24">
  <div class="max-w-7xl mx-auto px-6 grid gap-12 md:grid-cols-4 text-sm">

    <h2 class="text-3xl font-semibold mb-4">Contact Us</h2>
    <div>
      <h4 class="font-semibold mb-3">Head Office</h4>
      <p class="text-zinc-400">
        Indonesia<br>
        Operating across major quarry areas
      </p>
    </div>

    <div>
      <h4 class="font-semibold mb-3">Email</h4>
      <p class="text-zinc-400">
        <a href="mailto:export@stonecompany.com" class="hover:text-white">
          export@stonecompany.com
        </a>
      </p>
    </div>

    <div>
      <h4 class="font-semibold mb-3">WhatsApp</h4>
      <p class="text-zinc-400">
        <a href="https://wa.me/628123456789" class="hover:text-white">
          +62 812-3456-789
        </a>
      </p>
    </div>

    <div>
      <h4 class="font-semibold mb-3">Business Hours</h4>
      <p class="text-zinc-400">
        Mon – Fri<br>
        08.00 – 17.00 (GMT+7)
      </p>
    </div>

  </div>
</section>

<section class="py-24 bg-neutral-300">
  <div class="max-w-4xl mx-auto px-6">

    <h2 class="text-3xl font-semibold text-center mb-12">
      Export Inquiry Form
    </h2>

    <form class="grid gap-6">

      <div class="grid md:grid-cols-2 gap-6">
        <input type="text" placeholder="Company Name"
          class="bg-neutral-300 border border-neutral-800 rounded-md px-4 py-3">
        <input type="text" placeholder="Country"
          class="bg-neutral-300 border border-neutral-800 rounded-md px-4 py-3">
      </div>

      <div class="grid md:grid-cols-2 gap-6">
        <input type="text" placeholder="Contact Person"
          class="bg-neutral-300 border border-neutral-800 rounded-md px-4 py-3">
        <input type="email" placeholder="Email Address"
          class="bg-neutral-300 border border-neutral-800 rounded-md px-4 py-3">
      </div>

      <div class="grid md:grid-cols-2 gap-6">
        <select class="bg-neutral-300 border border-neutral-800 rounded-md px-4 py-3">
          <option>Product Interest</option>
          <option>Andesite</option>
          <option>Marble</option>
          <option>Limestone</option>
          <option>Basalt</option>
          <option>Custom Order</option>
        </select>

        <input type="text" placeholder="Estimated Quantity (sqm / ton)"
          class="bg-neutral-300 border border-neutral-800 rounded-md px-4 py-3">
      </div>

      <textarea rows="5" placeholder="Project details / specifications"
        class="bg-neutral-300 border border-neutral-800 rounded-md px-4 py-3"></textarea>

      <div class="text-center mt-6">
        <button type="submit"
          class="px-8 py-3 bg-emerald-600 rounded-md font-semibold hover:bg-emerald-500">
          Send Inquiry
        </button>
      </div>

    </form>
  </div>
</section>

<section class="py-20">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-12 text-sm">

    <div>
      <h4 class="font-semibold mb-3">Company Type</h4>
      <p class="text-zinc-400">
        Natural Stone Supplier & Exporter
      </p>
    </div>

    <div>
      <h4 class="font-semibold mb-3">Market Coverage</h4>
      <p class="text-zinc-400">
        Asia, Middle East, Europe, North America
      </p>
    </div>

    <div>
      <h4 class="font-semibold mb-3">Documents</h4>
      <p class="text-zinc-400">
        COO, Invoice, Packing List, HS Code, MSDS
      </p>
    </div>

  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-neutral-300 border-t border-neutral-800">
  <div class="max-w-7xl mx-auto px-6 py-16">

    <div class="grid gap-12 md:grid-cols-4">

      <!-- COMPANY INFO -->
      <div>
        <h3 class="text-xl font-semibold text-white">StoneExport</h3>
        <p class="mt-4 text-sm text-zinc-400 leading-relaxed">
          Indonesian natural stone exporter supplying premium quality stones
          for residential, commercial, and infrastructure projects worldwide.
        </p>
      </div>

      <!-- PRODUCTS -->
      <div>
        <h4 class="font-semibold mb-4">Products</h4>
        <ul class="space-y-2 text-sm text-zinc-400">
          <li>Andesite Stone</li>
          <li>Marble</li>
          <li>Limestone</li>
          <li>Basalt</li>
          <li>Custom Stone</li>
        </ul>
      </div>

      <!-- EXPORT INFO -->
      <div>
        <h4 class="font-semibold mb-4">Export Services</h4>
        <ul class="space-y-2 text-sm text-zinc-400">
          <li>Worldwide Shipping</li>
          <li>International Quality Standard</li>
          <li>Secure Packaging</li>
          <li>Bulk & Project Supply</li>
          <li>Export Documentation</li>
        </ul>
      </div>

      <!-- CONTACT -->
      <div>
        <h4 class="font-semibold mb-4">Contact</h4>
        <ul class="space-y-3 text-sm text-zinc-400">
          <li>
            📍 Indonesia
          </li>
          <li>
            📧 <a href="mailto:export@stonecompany.com" class="hover:text-white">
              export@stonecompany.com
            </a>
          </li>
          <li>
            📞 <a href="https://wa.me/628123456789" class="hover:text-white">
              +62 812-3456-789
            </a>
          </li>
        </ul>
      </div>

    </div>

    <!-- BOTTOM -->
    <div class="mt-12 pt-6 border-t border-neutral-800 text-center text-sm text-zinc-500">
      © 2026 StoneExport Indonesia. All rights reserved.
    </div>

  </div>
</footer>

</x-layouts::appuser>

