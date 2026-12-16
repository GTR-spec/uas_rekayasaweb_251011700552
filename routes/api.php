<?php

use App\Http\Controllers\Api\V1\ProdukApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('/produk', [ProdukApiController::class, 'index']);
        Route::get('/produk/{id}', [ProdukApiController::class, 'show'])->whereNumber('id');
        Route::post('/produk', [ProdukApiController::class, 'store']);
        Route::match(['put', 'patch'], '/produk/{id}', [ProdukApiController::class, 'update'])->whereNumber('id');
        Route::delete('/produk/{id}', [ProdukApiController::class, 'destroy'])->whereNumber('id');
        Route::post('/produk/{id}/restock', [ProdukApiController::class, 'restock'])->whereNumber('id');
    });
});