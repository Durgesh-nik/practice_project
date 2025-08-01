<?php

use Illuminate\Support\Facades\Route;
use Modules\Leads\Http\Controllers\LeadsController;

// Route::middleware(['auth:api'])->group(function () {
//     Route::apiResource('leads', LeadsController::class)->names('leads');
// });
Route::middleware(['auth:api'])->group(function () {
    Route::get('leads/', [LeadsController::class, 'index']);
    Route::post('leads/', [LeadsController::class, 'store']);
    Route::get('leads/{id}', [LeadsController::class, 'show']);
    Route::put('leads/{id}', [LeadsController::class, 'update']);
    Route::delete('leads/{id}', [LeadsController::class, 'destroy']);
});
