<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function products(Request $request)
    // {
    //     return view('products');
    // }

    public function indexPublic(Request $request)
{
    // Ambil input search dan category dari query string
    $search = $request->query('search');
    $category = $request->query('category');

    // Query produk dengan relasi ke kategori
    $products = Product::with('product_category')
        ->when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhereHas('product_category', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        })
        ->when($category, function ($query, $category) {
            $query->whereHas('product_category', function ($q) use ($category) {
                $q->where('name', $category);
            });
        })
        ->paginate(9)
        ->appends($request->all());

    // Ambil semua kategori (untuk menu atau filter di view)
    $categories = ProductCategory::all();

    return view('products', compact('products', 'categories'));
}



    public function index(Request $request)
    {
        // Ambil semua kategori beserta total produk dan stoknya
        $categories = ProductCategory::withCount('products')
            ->withSum('products', 'stock')
            ->withSum('products', 'price')
            ->get();

        // Ambil input search (jika ada)
        $search = $request->query('search');

        // Query produk dengan relasi ke kategori
        $products = Product::with('product_category')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('product_category', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->paginate(9)->appends($request->all());

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function productDetail($id)
    {
        $product = Product::where('id', $id)->with('product_category')->firstOrFail();
        return view('detailProduct', compact('product'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = ProductCategory::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());

        $request->validate([
            'name' => 'required|string|max:225',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'product_category_id' => 'required|exists:product_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imagePath = $request->file('image') ? $request->file('image')->store('products', 'public') : null;

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'product_category_id' => $request->product_category_id,
            'image' => $imagePath,
        ]);
        return redirect()->route('products.index')->with('success', 'Produk <b>' . $product->name . '</b> Product created successfully.');
        // return redirect()->back()->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        // Menggunakan Route Model Binding untuk mendapatkan instance produk
        $categories = ProductCategory::all();
        // Melemparkan produk dan semua kategori ke view edit
        return view('admin.products.edit', compact('categories', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:225',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            // Pastikan kategori yang dipilih valid, kecuali kategori saat ini (untuk unik)
            'product_category_id' => 'required|exists:product_categories,id',
            // Validasi gambar
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // 1. Hapus gambar lama dari disk 'public' jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            // 2. Upload gambar baru ke disk 'public'
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath; // Simpan path relatif di database
        }
        
        // Update data produk
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->product_category_id = $request->product_category_id;
        $product->save();

        return redirect()->route('products.index')->with('success', 'Product <b>' . $product->name . '</b> updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $productName = $product->name;
        
        // Hapus gambar dari storage (jika ada)
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product <b>' . $productName . '</b> deleted successfully.');
    }
    // public function product()
    // {
    //     $products = ['Laptop', 'Smartphone', 'Tablet', 'Smartwatch'];
    //     $categories = ['Electronics', 'Accessories', 'Software'];
    //     return view('products', compact('products', 'categories'));
    // }
}
