<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductItemController extends Controller
{
    public function index(Product $product)
    {
        return response()->json([
            'product_name' => $product->product_name, // Assuming 'name' column in products table
            'product_items' => $product->productItems,
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:product_items,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price' => 'required|numeric',
            'specification' => 'nullable|json',
        ]);

        $item = new ProductItem();
        $item->id = Str::uuid();
        $item->product_id = $product->id;
        $item->name = $validated['name'];
        $item->slug = $validated['slug'] ?? Str::slug($validated['name'] . '-' . Str::random(6));
        $item->description = $validated['description'] ?? null;
        if ($request->hasFile('image')) {
            $item->image = $request->file('image')->store('product_items', 'public');
        }
        $item->price = $validated['price'];
        $item->specification = $validated['specification']
            ? json_decode($validated['specification'], true)
            : null;
        $item->save();

        return response()->json($item, 201);
    }

    public function show(Product $product, ProductItem $productItem)
    {
        return response()->json($productItem);
    }

    public function update(Request $request, Product $product, ProductItem $productItem)
    {

        //  Manually decode if JSON
        if ($request->has('specification') && is_string($request->specification)) {
            $request->merge([
                'specification' => json_decode($request->specification, true),
            ]);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|nullable|string|unique:product_items,slug,' . $productItem->id,
            'description' => 'nullable|string',
            'image' => 'nullable|file|image|max:2048',
            'price' => 'sometimes|required|numeric',
            'specification' => 'nullable|array',
        ]);

        //  Handle image upload if file exists
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($productItem->image && Storage::disk('public')->exists($productItem->image)) {
                Storage::disk('public')->delete($productItem->image);
            }

            $validated['image'] = $request->file('image')->store('product-items', 'public');
        }

        $productItem->update($validated);

        return response()->json($productItem);
    }

    public function destroy(Product $product, ProductItem $productItem)
    {
        $productItem->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
