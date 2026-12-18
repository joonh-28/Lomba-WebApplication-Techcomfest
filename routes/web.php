<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\SuperadminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Customer)
|--------------------------------------------------------------------------
*/

// Landing page and customer flow
Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/about-us', [CustomerController::class, 'about'])->name('customer.about');
Route::get('/kontak', [CustomerController::class, 'contact'])->name('customer.contact');
Route::get('/faq', [CustomerController::class, 'faq'])->name('customer.faq');
Route::get('/foodcourt/{id}', [CustomerController::class, 'showFoodcourt'])->name('customer.foodcourt');
Route::get('/foodcourt/{foodcourtId}/merchant/{merchantId}', [CustomerController::class, 'showMerchant'])->name('customer.merchant');
Route::get('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
Route::post('/checkout', [CustomerController::class, 'processCheckout'])->middleware('throttle:10,1')->name('customer.checkout.process');
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/order/{orderNumber}', [CustomerController::class, 'trackOrder'])->name('customer.order.track');
    Route::get('/order/{orderNumber}/payment', [CustomerController::class, 'payment'])->name('customer.order.payment');
    Route::post('/order/{orderNumber}/payment', [CustomerController::class, 'payOrder'])->name('customer.order.payment.process');
    Route::patch('/order/{orderNumber}/cancel', [CustomerController::class, 'cancelOrder'])->name('customer.order.cancel');
    Route::get('/order/{orderNumber}/status', [CustomerController::class, 'orderStatus'])->name('customer.order.status');
    Route::get('/orders/status', [CustomerController::class, 'activeOrders'])->name('customer.orders.status');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password reset (forgot password)
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.store');
});

/*
|--------------------------------------------------------------------------
| Merchant Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:merchant'])->prefix('merchant')->name('merchant.')->group(function () {
    Route::get('/dashboard', [MerchantController::class, 'dashboard'])->name('dashboard');
    Route::patch('/status', [MerchantController::class, 'toggleStatus'])->name('status');

    // Orders
    Route::get('/orders', [MerchantController::class, 'orders'])->name('orders');
    Route::patch('/orders/{id}/status', [MerchantController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::patch('/orders/{orderId}/bulk-status', [MerchantController::class, 'updateOrderBulkStatus'])->name('orders.bulk-status');
    Route::patch('/orders/{orderId}/cancel', [MerchantController::class, 'cancelOrder'])->name('orders.cancel');

    // Menu Management
    Route::get('/menu', [MerchantController::class, 'menuIndex'])->name('menu.index');
    Route::get('/menu/create', [MerchantController::class, 'menuCreate'])->name('menu.create');
    Route::post('/menu', [MerchantController::class, 'menuStore'])->name('menu.store');
    Route::get('/menu/{id}/edit', [MerchantController::class, 'menuEdit'])->name('menu.edit');
    Route::put('/menu/{id}', [MerchantController::class, 'menuUpdate'])->name('menu.update');
    Route::delete('/menu/{id}', [MerchantController::class, 'menuDestroy'])->name('menu.destroy');

    // Account Settings
    Route::get('/account', [MerchantController::class, 'account'])->name('account');
    Route::put('/account', [MerchantController::class, 'updateAccount'])->name('account.update');

    // Account - Foodstall Information
    Route::get('/account/info', [MerchantController::class, 'accountInfo'])->name('account.info');
    Route::put('/account/info', [MerchantController::class, 'updateAccountInfo'])->name('account.info.update');

    // Account - Password
    Route::get('/account/password', [MerchantController::class, 'accountPassword'])->name('account.password');
    Route::put('/account/password', [MerchantController::class, 'updatePassword'])->name('account.password.update');

    // Menu - Toggle Availability
    Route::patch('/menu/{id}/toggle-availability', [MerchantController::class, 'toggleMenuAvailability'])->name('menu.toggle-availability');
});

/*
|--------------------------------------------------------------------------
| Owner Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/overview', [OwnerController::class, 'overview'])->name('overview');

    // Food Court Management
    Route::get('/foodcourt/edit', [OwnerController::class, 'editFoodcourt'])->name('foodcourt.edit');
    Route::put('/foodcourt', [OwnerController::class, 'updateFoodcourt'])->name('foodcourt.update');

    // Account security
    Route::get('/account/password', [OwnerController::class, 'editPassword'])->name('account.password.edit');
    Route::put('/account/password', [OwnerController::class, 'updatePassword'])->name('account.password');

    // Food Stalls Management
    Route::get('/merchants', [OwnerController::class, 'merchantsIndex'])->name('merchants.index');
    Route::get('/merchants/create', [OwnerController::class, 'merchantsCreate'])->name('merchants.create');
    Route::post('/merchants', [OwnerController::class, 'merchantsStore'])->name('merchants.store');
    Route::get('/merchants/{id}/edit', [OwnerController::class, 'merchantsEdit'])->name('merchants.edit');
    Route::put('/merchants/{id}', [OwnerController::class, 'merchantsUpdate'])->name('merchants.update');
    Route::patch('/merchants/{id}/toggle', [OwnerController::class, 'merchantsToggle'])->name('merchants.toggle');
    Route::delete('/merchants/{id}', [OwnerController::class, 'merchantsDestroy'])->name('merchants.destroy');
});

/*
|--------------------------------------------------------------------------
| Superadmin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperadminController::class, 'dashboard'])->name('dashboard');

    // Food Courts Management
    Route::get('/foodcourts', [SuperadminController::class, 'foodcourtsIndex'])->name('foodcourts.index');
    Route::get('/foodcourts/create', [SuperadminController::class, 'foodcourtsCreate'])->name('foodcourts.create');
    Route::post('/foodcourts', [SuperadminController::class, 'foodcourtsStore'])->name('foodcourts.store');
    Route::get('/foodcourts/{id}/edit', [SuperadminController::class, 'foodcourtsEdit'])->name('foodcourts.edit');
    Route::put('/foodcourts/{id}', [SuperadminController::class, 'foodcourtsUpdate'])->name('foodcourts.update');
    Route::patch('/foodcourts/{id}/toggle', [SuperadminController::class, 'foodcourtsToggle'])->name('foodcourts.toggle');
    Route::delete('/foodcourts/{id}', [SuperadminController::class, 'foodcourtsDestroy'])->name('foodcourts.destroy');

    // Landing Page Banners Management
    Route::get('/banners', [SuperadminController::class, 'bannersIndex'])->name('banners.index');
    Route::get('/banners/create', [SuperadminController::class, 'bannersCreate'])->name('banners.create');
    Route::post('/banners', [SuperadminController::class, 'bannersStore'])->name('banners.store');
    Route::get('/banners/{id}/edit', [SuperadminController::class, 'bannersEdit'])->name('banners.edit');
    Route::put('/banners/{id}', [SuperadminController::class, 'bannersUpdate'])->name('banners.update');
    Route::patch('/banners/{id}/toggle', [SuperadminController::class, 'bannersToggle'])->name('banners.toggle');
    Route::delete('/banners/{id}', [SuperadminController::class, 'bannersDestroy'])->name('banners.destroy');
});
