<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SubCategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductFilterController;
use App\Http\Controllers\Api\ProductItemController;
use Illuminate\Broadcasting\BroadcastController;
use App\Events\TestEvent;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

// Test route for debugging authentication
Route::get('/test-auth', function (Request $request) {
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => auth()->user(),
        'headers' => $request->headers->all(),
        'auth_header' => $request->header('Authorization'),
    ]);
})->middleware('auth:api');

// Test route to trigger broadcasting event
Route::post('/test-broadcast', function (Request $request) {
    event(new TestEvent('Hello from API!'));
    return response()->json(['message' => 'Event broadcasted successfully']);
})->middleware('auth:api');

// Broadcasting authentication route
Route::post('/broadcasting/auth', [BroadcastController::class, 'authenticate'])
    ->middleware('auth:api');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->prefix('admin')->group(function () {
    Route::get('categories/', [CategoryController::class, 'index']);
    Route::post('categories/', [CategoryController::class, 'store']);
    Route::get('categories/{category:slug}', [CategoryController::class, 'show']);
    Route::put('categories/{category:slug}', [CategoryController::class, 'update']);
    Route::delete('categories/{category:slug}', [CategoryController::class, 'destroy']);

    Route::get('categories/{category:slug}/subcategories', [SubCategoryController::class, 'index']);
    Route::post('categories/{category:slug}/subcategories', [SubCategoryController::class, 'store']);
    Route::get('categories/{category:slug}/subcategories/{subCategory:slug}', [SubCategoryController::class, 'show']);
    Route::put('categories/{category:slug}/subcategories/{subCategory:slug}', [SubCategoryController::class, 'update']);
    Route::delete('categories/{category:slug}/subcategories/{subCategory:slug}', [SubCategoryController::class, 'destroy']);

    Route::get('products/', [ProductController::class, 'index']);
    Route::post('products/', [ProductController::class, 'store']);
    Route::get('products/{product:slug}', [ProductController::class, 'show']);
    Route::put('products/{product:slug}', [ProductController::class, 'update']);
    Route::delete('products/{product:slug}', [ProductController::class, 'destroy']);
    Route::prefix('filter')->group(function () {
        Route::get('/categories', [ProductFilterController::class, 'getCategories']);
        Route::get('/categories/{id}/subcategories', [ProductFilterController::class, 'getSubcategories']);
        Route::get('/products', [ProductFilterController::class, 'filterProducts']);
    });


    Route::prefix('products/{product:slug}/items')->group(function () {
        Route::get('/', [ProductItemController::class, 'index']);
        Route::post('/', [ProductItemController::class, 'store']);
        Route::get('{productItem:slug}', [ProductItemController::class, 'show']);
        Route::put('{productItem:slug}', [ProductItemController::class, 'update']);
        Route::delete('{productItem:slug}', [ProductItemController::class, 'destroy']);
    });

    Route::get('/categories/{category:id}/sub_categories', [SubCategoryController::class, 'subcategories']);
    Route::get('/subcategories/{id}/products', [ProductController::class, 'getBySubcategory']);



});
