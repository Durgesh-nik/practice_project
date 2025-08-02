<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ProductCreated;
use App\Models\User;
use Illuminate\Support\Facades\Notification;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        return Product::with('subcategory')->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sub_category_id' => 'required|exists:sub_categories,id',
            'product_name' => 'required|string|max:255',
            'product_image' => 'required|file|image|max:2048', // or use file if you're uploading
        ]);

        // Handle image upload
        $imagePath = $request->file('product_image')->store('products', 'public');

        $slug = $this->generateUniqueSlug($validated['product_name']);

        $product = Product::create([
            'sub_category_id' => $validated['sub_category_id'],
            'product_name' => $validated['product_name'],
            'product_image' => $imagePath,
            'slug' => $slug,
        ]);


        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
        Notification::send($user, new ProductCreated($product, $user->id));

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return $product->load('subcategory');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_name' => 'sometimes|string|max:255',
            'product_image' => 'sometimes|file|image|max:2048',
            'sub_category_id' => 'sometimes|uuid|exists:sub_categories,id',
        ]);

        // Generate unique slug for updated name (optional)
        if (isset($validated['product_name'])) {
            $validated['slug'] = $this->generateUniqueSlug($validated['product_name'], $product->id);
        }

        // Handle product image
        if ($request->hasFile('product_image')) {
            if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
                Storage::disk('public')->delete($product->product_image);
            }

            $validated['product_image'] = $request->file('product_image')->store('products', 'public');
        }

        $product->update($validated);

        return response()->json([
            'message' => 'Product updated',
            'data' => $product->fresh() // return updated data
        ]);
    }

    public function destroy($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    // Helper function
    private function generateUniqueSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (
            Product::where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    public function getBySubcategory(string $subcategoryId): JsonResponse
    {
        try {
            Log::info('Fetching products for subcategory: ' . $subcategoryId);

            // Validate subcategory exists
            $subcategory = SubCategory::find($subcategoryId);
            if (!$subcategory) {
                return response()->json([
                    'error' => 'Subcategory not found',
                    'status' => 'error'
                ], 404);
            }

            // Get products with pagination
            $products = Product::where('sub_category_id', $subcategoryId)
                ->with(['category', 'subcategory']) // Include relationships if needed
                ->paginate(request('per_page', 10));

            return response()->json([
                'data' => $products,
                'status' => 'success'
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching products by subcategory: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to fetch products',
                'message' => $e->getMessage(),
                'status' => 'error'
            ], 500);
        }
    }
}
