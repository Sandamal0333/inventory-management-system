<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Http\Controllers\StockLogController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    $totalProducts = Product::count();
    $totalStock = Product::sum('quantity');
    $lowStock = Product::where('quantity', '<', 5)->count();

    return view('dashboard', compact('totalProducts', 'totalStock', 'lowStock'));
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}/edit', [ProductController::class, 'edit']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    Route::get('/products/{id}/stock-in', [ProductController::class, 'stockInForm']);
    Route::post('/products/{id}/stock-in', [ProductController::class, 'stockIn']);

    Route::get('/products/{id}/stock-out', [ProductController::class, 'stockOutForm']);
    Route::post('/products/{id}/stock-out', [ProductController::class, 'stockOut']);

    Route::get('/stock-logs', [StockLogController::class, 'index']);

});

require __DIR__ . '/auth.php';
