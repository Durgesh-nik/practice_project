<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\JsonResponse;

class SubCategoryController extends Controller
{
    public function index(Category $category)
    {
        return response()->json($category->subcategories);
    }

    public function show(Category $category, SubCategory $subCategory)
    {
        if ($subCategory->category_id !== $category->id) {
            return response()->json(['error' => 'SubCategory not found in this category'], 404);
        }

        return response()->json($subCategory);
    }

    public function store(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|unique:sub_categories,name,NULL,id,category_id,' . $category->id
        ]);

        $slug = SubCategory::generateUniqueSlug($request->name);

        $subCategory = $category->subCategories()->create([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        return response()->json($subCategory, 201);
    }

    public function update(Request $request, Category $category, SubCategory $subCategory)
    {
        try {
            // Ensure the subcategory belongs to the specified category
            if ($subCategory->category_id !== $category->id) {
                return response()->json(['error' => 'Subcategory does not belong to the specified category'], 404);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:sub_categories,name,' . $subCategory->id . ',id,category_id,' . $category->id
            ]);

            if ($subCategory->name !== $validated['name']) {
                $subCategory->name = $validated['name'];
                $subCategory->slug = SubCategory::generateUniqueSlug(
                    $validated['name'],
                    $category->id,
                    $subCategory->id
                );
                $subCategory->save();
            }

            return response()->json([
                'message' => 'Subcategory updated successfully',
                'data' => $subCategory->fresh()
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Category or subcategory not found'], 404);
        } catch (\Exception $e) {
            Log::error('Subcategory update error: ' . $e->getMessage(), [
                'category_id' => $category->id,
                'subcategory_id' => $subCategory->id,
                'request_data' => $request->all(),
            ]);
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    public function destroy(Category $category, SubCategory $subCategory)
    {
        if ($subCategory->category_id !== $category->id) {
            return response()->json(['error' => 'Invalid subcategory'], 404);
        }

        $subCategory->delete();
        return response()->json(['message' => 'SubCategory deleted successfully']);
    }


    public function subcategories(Category $category): JsonResponse
    {
        try {
            Log::info('Found category: ' . $category->name);

            // Load the subcategories relationship
            $category->load('subCategories');

            Log::info('Subcategories count: ' . $category->subCategories->count());

            return response()->json([
                'data' => $category->subCategories,
                'status' => 'success'
            ]);
        } catch (\Exception $e) {
            Log::error('Error in subcategories method: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to fetch subcategories',
                'message' => $e->getMessage(),
                'status' => 'error'
            ], 500);
        }
    }


}
