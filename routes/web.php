<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public storefront
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/order/confirm/{code}', [OrderController::class, 'confirm'])->name('orders.confirm');
Route::get('/order/{code}', [OrderController::class, 'details'])->name('orders.details');
Route::get('/track', [OrderController::class, 'trackForm'])->name('track');
Route::post('/track', [OrderController::class, 'trackSubmit'])->name('track.submit');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [Admin\AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [Admin\AuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [Admin\AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [Admin\DashboardController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [Admin\DashboardController::class, 'showOrder'])->name('orders.show');
    Route::post('/orders/{order}/status', [Admin\DashboardController::class, 'updateStatus'])->name('orders.status');

    Route::get('/items', [Admin\MenuController::class, 'items'])->name('items');
    Route::get('/items/new', [Admin\MenuController::class, 'create'])->name('items.create');
    Route::post('/items', [Admin\MenuController::class, 'store'])->name('items.store');
    Route::get('/items/{item}/edit', [Admin\MenuController::class, 'edit'])->name('items.edit');
    Route::post('/items/{item}', [Admin\MenuController::class, 'update'])->name('items.update');
    Route::post('/items/{item}/delete', [Admin\MenuController::class, 'delete'])->name('items.delete');

    Route::get('/categories', [Admin\MenuController::class, 'categories'])->name('categories');
    Route::post('/categories', [Admin\MenuController::class, 'storeCategory'])->name('categories.store');
    Route::post('/categories/{category}/delete', [Admin\MenuController::class, 'deleteCategory'])->name('categories.delete');
});
