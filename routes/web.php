<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\ProductController as AdminProductController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::prefix('products')->group(function () {
    Route::get('/', [UserProductController::class, 'index'])->name('products.index');
    Route::get('/{slug}', [UserProductController::class, 'show'])->name('products.show');
});



Route::get('/detailproducts', function () {
    return view('pages.user.detailproducts');
})->name('detailproducts');
Route::get('/login', function () {
    return view('pages.auth.login');
})->name('login');
Route::get('/register', function () {
    return view('pages.auth.register');
})->name('register');


/*
|--------------------------------------------------------------------------
| 🛠 ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::view('/dashboard', 'pages.admin.dashboard')->name('dashboard');

    Route::resource('/products', AdminProductController::class);
});



require __DIR__.'/settings.php';
