<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Log;

class ProductFilterController extends Controller
{
    public function getCategories()
    {
        try {
            $categories = Category::select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json($categories);
        } catch (\Exception $e) {
            Log::error('Error fetching categories: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load categories'], 500);
        }
    }


    public function getSubcategories($id)  // Changed from $categoryId to $id
    {
        try {
            // Add more specific error logging
            Log::info("Fetching subcategories for category ID: {$id}");

            $category = Category::find($id);

            if (!$category) {
                Log::warning("Category not found with ID: {$id}");
                return response()->json([], 404);
            }

            $subcategories = $category->subCategories()
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            Log::info("Found " . $subcategories->count() . " subcategories for category {$id}");

            return response()->json($subcategories);
        } catch (\Exception $e) {
            Log::error("Error fetching subcategories for category {$id}: " . $e->getMessage());
            return response()->json([], 500);
        }
    }


    public function filterProducts(Request $request)
    {
        try {
            $query = Product::with(['subCategory.category']);

            Log::info('Filter request received:', $request->all());

            if ($request->filled('category_id')) {
                $query->whereHas('subCategory.category', function ($q) use ($request) {
                    $q->where('id', $request->category_id);
                });
            }

            if ($request->filled('subcategory_id')) {
                $query->where('sub_category_id', $request->subcategory_id);
            }

            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    // Only search in product_name (remove description search)
                    $q->where('product_name', 'like', "%{$request->search}%")
                        ->orWhereHas('subCategory', function ($subQ) use ($request) {
                            $subQ->where('name', 'like', "%{$request->search}%");
                        })
                        ->orWhereHas('subCategory.category', function ($catQ) use ($request) {
                            $catQ->where('name', 'like', "%{$request->search}%");
                        });
                });
            }

            $perPage = $request->input('per_page', 10);
            $results = $query->paginate($perPage);
            $results->appends($request->query());

            return response()->json($results);
        } catch (\Exception $e) {
            Log::error('Error filtering products: ' . $e->getMessage());
            return response()->json([
                'data' => [],
                'message' => 'Failed to filter products'
            ], 500);
        }
    }
}
