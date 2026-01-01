<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Main application routes
| Authentication routes are provided by Laravel starter-kit (Fortify)
*/

// Redirects users directly to product listing

Route::get('/', fn () => redirect()->route('products.index'))->name('home');

// Accessible to both guest and authenticated users
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Routes that require authentication
Route::middleware(['auth'])->group(function () {

    // Redirected to products page to keep UX simple
    Route::get('/dashboard', function () {
        return redirect()->route('products.index');
    })->name('dashboard');

    // Only authenticated users can access these
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
});
require __DIR__.'/settings.php';
