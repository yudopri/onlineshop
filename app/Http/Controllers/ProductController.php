<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\DetailProduct;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /* ================= LIST ================= */
    public function index()
    {
        $products = Product::with('primaryImage')->latest()->paginate(10);
        return view('pages.admin.products.index', compact('products'));
    }

    /* ================= CREATE FORM ================= */
    public function create()
    {
        return view('pages.admin.products.create');
    }

    /* ================= STORE ================= */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'type' => 'required',
        'gallery.*' => 'image|mimes:jpg,jpeg,png|max:2048'
    ]);

    DB::transaction(function () use ($request) {

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . uniqid(),
            'type' => $request->type,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'applications' => $request->applications,
        ]);

        DetailProduct::create([
            'product_id' => $product->id,
            'size' => $request->size,
            'thickness' => $request->thickness,
            'finish' => $request->finish,
            'color' => $request->color,
        ]);

        // === GALLERY ===
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $key => $image) {
                $path = $image->store('products', 'public');

                // SIMPAN MAIN IMAGE KE PRODUCTS
                if ($key == 0) {
                    $product->update(['main_image' => $path]);
                }

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $key == 0
                ]);
            }
        }
    });

    return redirect()->route('admin.products.index')->with('success', 'Product created');
}

    /* ================= SHOW ================= */
    public function show($slug)
    {
        $product = Product::with(['detail','images','primaryImage'])
            ->where('slug',$slug)
            ->firstOrFail();

        $relatedProducts = Product::where('type', $product->type)
            ->where('id','!=',$product->id)
            ->take(4)->get();

        return view('pages.admin.products.show', compact('product','relatedProducts'));
    }

    /* ================= EDIT FORM ================= */
    public function edit(Product $product)
    {
        $product->load('detail','images');
        return view('pages.admin.products.edit', compact('product'));
    }

    /* ================= UPDATE ================= */
   public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required',
        'type' => 'required',
        'gallery.*' => 'image|mimes:jpg,jpeg,png|max:2048'
    ]);

    DB::transaction(function () use ($request, $product) {

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $product->id,
            'type' => $request->type,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'applications' => $request->applications,
        ]);

        $product->detail()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'size' => $request->size,
                'thickness' => $request->thickness,
                'finish' => $request->finish,
                'color' => $request->color,
            ]
        );

        // === TAMBAH GAMBAR BARU ===
        if ($request->hasFile('gallery')) {

            foreach ($request->file('gallery') as $key => $image) {

                $path = $image->store('products', 'public');

                // Kalau belum ada main_image → jadikan primary
                if (!$product->main_image) {
                    $product->update(['main_image' => $path]);
                    $isPrimary = true;
                } else {
                    $isPrimary = false;
                }

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $isPrimary
                ]);
            }
        }
    });

    return redirect()->route('admin.products.index')->with('success','Product updated');
}


    /* ================= DELETE ================= */
    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {

            foreach ($product->images as $img) {
                Storage::disk('public')->delete($img->image_path);
            }

            $product->images()->delete();
            $product->detail()->delete();
            $product->delete();
        });

        return redirect()->route('admin.products.index')->with('success','Product deleted');
    }
}
