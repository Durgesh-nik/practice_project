<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductItem;
use Illuminate\Support\Str;

class ProductItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();

        foreach ($products as $product) {
            // Create 3 product items for each product
            for ($i = 1; $i <= 3; $i++) {
                ProductItem::create([
                    'id' => Str::uuid(),
                    'product_id' => $product->id,
                    'name' => $product->name . ' Item ' . $i,
                    'slug' => Str::slug($product->name . '-item-' . $i . '-' . Str::random(6)),
                    'description' => 'Description for ' . $product->name . ' Item ' . $i,
                    'price' => rand(100, 999),
                    'image' => null,
                ]);
            }
        }
    }
}
