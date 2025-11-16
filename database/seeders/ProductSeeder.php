<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductCategory;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Product Categories
        $categories = ['Men', 'Women', 'Kids', 'Accessories', 'Footwear', 'Sportwear', 'Formal', 'Casual', 'Party'];

        $categoryIds = [];
        foreach ($categories as $category) {
            $cat = ProductCategory::updateOrCreate([
                'name' => $category
            ]);
            $categoryIds[] = $cat->id;
        }

        // Seed Products
        for ($i = 1; $i <= 50; $i++) {
            Product::updateOrCreate([
                'name' => 'Product ' . $i,
                'description' => 'Description for Product ' . $i,
                'price' => rand(10000, 500000) / 100,
                'stock' => rand(0, 100),
                'image' => 'product' . $i . '.jpg',
                'product_category_id' => $categoryIds[array_rand($categoryIds)],
            ]);
        }
    }
}
