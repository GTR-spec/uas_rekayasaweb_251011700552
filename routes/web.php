<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'admin'
        ? redirect()->route('produk.index')
        : redirect()->route('checkout.create');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user?->role === 'admin') {
        return view('dashboard', [
            'totalProduk' => Produk::count(),
            'totalKategori' => Kategori::count(),
            'totalUsers' => User::count(),
            'produks' => collect(),
        ]);
    }

    $produks = Produk::with('kategori')
        ->orderBy('nama_produk')
        ->get();

    return view('dashboard', [
        'totalProduk' => null,
        'totalKategori' => null,
        'totalUsers' => null,
        'produks' => $produks,
    ]);
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/api-dashboard', function () {
            $user = auth()->user();

            if (! session('api_token') && method_exists($user, 'createToken')) {
                $user->tokens()->where('name', 'admin-api-dashboard')->delete();
                $token = $user->createToken('admin-api-dashboard')->plainTextToken;
                session(['api_token' => $token]);
            }

            return view('admin.dashboard-api');
        })->name('admin.api-dashboard');

        Route::get('/admin/pesanan', [CheckoutController::class, 'adminIndex'])->name('admin.pesanan.index');
        Route::patch('/admin/pesanan/{pesanan}/status', [CheckoutController::class, 'updateStatus'])->name('admin.pesanan.status');

        Route::resource('kategori', KategoriController::class);
        Route::resource('produk', ProdukController::class);
        Route::resource('users', AdminUserController::class)
            ->except(['show', 'create', 'edit'])
            ->names('admin.users');
    });

    Route::middleware(['role:pelanggan'])->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    });

    Route::middleware(['role:pelanggan,admin'])->group(function () {
        Route::get('/pesanan', [CheckoutController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [CheckoutController::class, 'show'])->name('pesanan.show');
    });
});

require __DIR__.'/auth.php';