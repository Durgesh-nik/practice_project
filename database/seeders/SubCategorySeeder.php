<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Str;

class SubCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Example: Seed subcategories for specific categories

        $categories = Category::all()->keyBy('slug');

        $data = [
            'electronics' => ['Mobile Phones', 'Laptops', 'Televisions'],
            'clothes'     => ['Men', 'Women', 'Kids'],
        ];

        foreach ($data as $categorySlug => $subcategories) {
            $category = $categories[$categorySlug] ?? null;

            if (!$category) {
                continue;
            }

            foreach ($subcategories as $name) {
                SubCategory::create([
                    'id'          => Str::uuid(),
                    'name'        => $name,
                    'slug'        => SubCategory::generateUniqueSlug($name),
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}

