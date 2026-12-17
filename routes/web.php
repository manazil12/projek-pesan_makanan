<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAppController;
use App\Http\Controllers\AdminPageController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ShopDetailsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuCategoryController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/dashboard', [AdminOrderController::class, 'dashboard'])->name('admin.dashboard');
// app
Route::get('/admin/app-profile', [AdminAppController::class, 'appProfile'])->name('admin.app-profile');


// page
Route::get('/admin/page-login', [AdminPageController::class, 'pageLogin'])->name('admin.page-login');
Route::get('/admin/page-lock-screen', [AdminPageController::class, 'pageLockScreen'])->name('admin.page-lock-screen');

// user
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [AboutController::class, 'index'])->name('about');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::get('/kategori', [MenuCategoryController::class, 'index'])->name('menu.categories');
Route::get('/menu', [ShopController::class, 'index'])->name('shop');
Route::get('/menu/detail', [ShopDetailsController::class, 'index'])->name('food.detail');

//cart
Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/update/{id}', [CartController::class, 'updateQty'])->name('cart.update');
Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/keranjang/clear', function () {
    session()->forget('cart');
    return redirect()->route('cart');
})->name('cart.clear');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/payment/simulate/{order}', [PaymentSimulationController::class, 'show'])->name('payment.simulate.show');
Route::post('/payment/simulate/{order}/pay', [PaymentSimulationController::class, 'pay'])->name('payment.simulate.pay');
Route::get('/lacak-pesanan', [OrderTrackingController::class, 'index'])->name('order.tracking');

// menu
// menu
Route::get('/admin/product-grid', [AdminMenuController::class, 'productGrid'])->name('admin.product-grid');
Route::get('/admin/product-list', [AdminMenuController::class, 'productList'])->name('admin.product-list');
Route::get('/admin/product-detail/{id?}', [AdminMenuController::class, 'productDetail'])->name('admin.product-detail');
Route::get('/admin/menu-cread', [AdminMenuController::class, 'index'])->name('admin.menu-cread');
Route::resource('admin-menus', AdminMenuController::class);

// order
Route::prefix('admin')->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders-id/{id?}', [AdminOrderController::class, 'show'])->name('admin.orders-id');
    Route::get('/product-order', [AdminOrderController::class, 'productOrder'])->name('admin.product-order');
    Route::get('/invoice/{id?}', [AdminOrderController::class, 'invoice'])->name('admin.invoice');
    Route::get('/customers', [AdminOrderController::class, 'customers'])->name('admin.customers');
    Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
    Route::patch('/orders/{id}/cancel', [AdminOrderController::class, 'cancel'])->name('admin.orders.cancel');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/{id}/simulate-payment', [AdminOrderController::class, 'simulatePayment'])->name('admin.orders.simulatePayment');
});