<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProfileController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;


// Route::get('/', function () {
//     return view('welcome');
//     // return 'hello';
// });


// HOME ROUTE
Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/about', [HomeController::class, 'about'])->name('about'); tidak perlu
Route::resource('home', HomeController::class); //menyediakan semua route untuk resource controller

// CART AND CHECKOUT ROUTES
Route::get('/cart', [HomeController::class, 'cart'])->name('cart');
Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');

// PRODUCT ROUTES
Route::get('/product', [ProductController::class, 'index'])->name('products');
Route::get('/product/{id}', [ProductController::class, 'productDetail'])->name('product.detail');
Route::get('/create', [ProductController::class, 'create']);
Route::post('/store', [ProductController::class, 'store']);
Route::resource('products', ProductController::class);

Route::prefix('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('products', ProductController::class);
        Route::resource('categories', ProductCategoryController::class);
    });


// Route::middleware('throttle:5,1')->group(function () {
    
//         // Route::get('/product', function () {
//         // return view('product');
//         // return 'product page';
//     // });
// });

Route::get('user/{id}/{name}', function ($id, $name) {
    return "User ID: " . $id . " Name: " . $name;
});

Route::post('/submit', function () {
    return 'Form submitted';
});

Route::put('/update', function () {
    return 'Resource updated';
});

Route::delete('/delete', function () {
    return 'Resource deleted';
});