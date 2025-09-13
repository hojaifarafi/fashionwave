<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PagesController;

Route::controller(App\Http\Controllers\Frontend\PagesController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about-us', 'about')->name('about');
    Route::get('/contact-us', 'contact')->name('contact');
    Route::post('/contact-us', 'storeContactMessage')->name('contact.store');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/terms-and-conditions', 'terms')->name('terms');
    Route::get('/privacy-policy', 'privacy')->name('privacy');
});
Route::get('/shop', [App\Http\Controllers\Frontend\ProductController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [App\Http\Controllers\Frontend\ProductController::class, 'show'])->name('product.show');
//Route::get('/category/{slug}', [App\Http\Controllers\Frontend\CategoryController::class, 'show'])->name('category.show');
Route::get('/compare-products',[App\Http\Controllers\Frontend\CompareController::class,'compareProducts'])->name('compare.products');
Route::get('/cart',[App\Http\Controllers\Frontend\CartController::class,'index'])->name('cart.index');
Route::get('/wish-list',[App\Http\Controllers\Frontend\WishlistController::class,'index'])->name('wishlist.index');
Route::get('/checkout',[App\Http\Controllers\Frontend\CheckoutController::class,'index'])->name('checkout.index');
Route::post('/subscribe', [App\Http\Controllers\Frontend\SubscribeController::class, 'subscribe'])->name('subscribe');
