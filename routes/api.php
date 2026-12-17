<?php

use App\Http\Controllers\Api\V1\ProdukApiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password tidak valid.',
                'data' => null,
            ], 401);
        }

        $token = $user->createToken('postman-api-v1')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login API berhasil.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ],
        ], 200);
    });

    Route::middleware(['auth:sanctum'])->post('/logout', function (Request $request) {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout API berhasil.',
            'data' => null,
        ], 200);
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('/produk', [ProdukApiController::class, 'index']);
        Route::get('/produk/{id}', [ProdukApiController::class, 'show'])->whereNumber('id');
        Route::post('/produk', [ProdukApiController::class, 'store']);
        Route::match(['put', 'patch'], '/produk/{id}', [ProdukApiController::class, 'update'])->whereNumber('id');
        Route::delete('/produk/{id}', [ProdukApiController::class, 'destroy'])->whereNumber('id');
        Route::post('/produk/{id}/restock', [ProdukApiController::class, 'restock'])->whereNumber('id');
    });
});