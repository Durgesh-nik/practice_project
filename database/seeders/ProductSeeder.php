<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subCategories = SubCategory::all();

        if ($subCategories->isEmpty()) {
            $this->command->warn('No subcategories found. Please seed SubCategory table first.');
            return;
        }

        foreach (range(1, 10) as $i) {
            $name = "Sample Product $i";
            $slug = $this->generateUniqueSlug($name);

            Product::create([
                'id' => Str::uuid(),
                'sub_category_id' => $subCategories->random()->id,
                'product_name' => $name,
                'slug' => $slug,
                'product_image' => 'https://via.placeholder.com/300x200.png?text=Product+' . $i,
            ]);
        }
    }

    private function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }
}
