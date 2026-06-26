<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;


Route::get('/', function () {
    return view('intro');
})->name('intro');

require __DIR__ . '/auth.php';


Route::middleware('auth')->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');

 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

  
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::get('/cart/items', [CartController::class, 'getItems']);
    Route::post('/cart/clear', [CartController::class, 'clear']);


    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle']);
    Route::get('/wishlist/items', [WishlistController::class, 'getItems']);
    Route::post('/wishlist/clear', [WishlistController::class, 'clear']);


    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');


    Route::get('admin/users', [UserController::class, 'index'])
        ->name('admin.users.index');

    Route::delete('admin/users/{id}', [UserController::class, 'destroy'])
        ->name('admin.users.destroy');


    Route::middleware('admin')
        ->prefix('admin')
        ->group(function () {

            Route::resource('products', ProductController::class);
            Route::resource('banners', BannerController::class);
            Route::resource('categories', CategoryController::class);
        });
});