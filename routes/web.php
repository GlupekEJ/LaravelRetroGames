<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CartController;
use Illuminate\Contracts\Session\Session;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::middleware('guest')->group(function () {
//login routes
Route::get('/login', [SessionController::class, 'create']);
Route::post('/login', [SessionController::class, 'store']);
//register routes
Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);

});
Route::delete('/logout', [SessionController::class, 'destroy'])->middleware('auth');
//products
Route::get('/', [ProductController::class, 'index']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products', [ProductController::class, 'store']);
});

Route::get('/products/{product}', [ProductController::class, 'show']);

//cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');

//search
Route::get('/search', SearchController::class);
// product categories
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/subcategories/{slug}', [SubcategoryController::class, 'show'])->name('subcategory.show');
