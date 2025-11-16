<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Container\Attributes\DB;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categories = ProductCategory::withCount('products')
        ->withSum('products as total_stock', 'stock')
        ->withSum('products as total_price', 'price')
        ->paginate(10);
        // with SQL to get count of products, sum of stock, and sum of price per category
        // $sql = DB::table('product_categories')
        //     ->leftJoin('products', 'product_categories.id', '=', 'products.product_category_id')
        //     ->select(
        //         'product_categories.*',
        //         DB::raw('COUNT(products.id) as products_count'),
        //         DB::raw('SUM(products.stock) as total_stock'),
        //         DB::raw('SUM(products.price) as total_price')
        //     )
        //     ->groupBy('product_categories.id')
        //     ->toSql();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name',
            'description' => 'nullable|string|max:1000',

        ]);
        
        ProductCategory::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // $category::new ProductCategory;
        // $category->name = $request->name;
        // $category->description = $request->description;
        // $category->save();

        return redirect()->back()->with('success', 'Product Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductCategory $productCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductCategory $productCategory)
    {
        //

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
        'name'=>'required|string|max:255|unique:product_categories,name,' . $id,
        'description'=>'nullable|string|max:1000',
        ]);
        $productCategory = ProductCategory::findOrFail($id);

        // dd($productCategory ,$request->all());

        $productCategory->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // return redirect()->back()->with('success', 'Product Category' . $productCategory->name . 'updated successfully.');
        return redirect()->back()->with('success', 'Product Category ' . $productCategory->name . ' updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $productCategory = ProductCategory::findOrFail($id);
        // dd($productCategory);
        // Cek apakah ada produk terkait sebelum menghapus (Opsional, tergantung kebijakan bisnis)
        if ($productCategory->products()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete category ' . $productCategory->name . ' because it still has products.');
        }
        
        $productCategory->delete();

        return redirect()->back()->with('success', 'Product Category ' . $productCategory->name . ' deleted successfully.');
        }
}
