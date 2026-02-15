<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductCommentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dang-nhap', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/dang-nhap', [AuthController::class, 'login'])->middleware('guest');
Route::get('/dang-ky', [AuthController::class, 'showRegisterForm'])->name('register')->middleware('guest');
Route::post('/dang-ky', [AuthController::class, 'register'])->middleware('guest');
Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/san-pham', [ProductController::class, 'index'])->name('products.index');
Route::get('/danh-muc/{slug}', [ProductController::class, 'category'])->name('products.category');
Route::get('/san-pham/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/them', [CartController::class, 'add'])->name('cart.add');
Route::put('/gio-hang/cap-nhat', [CartController::class, 'update'])->name('cart.update');
Route::delete('/gio-hang/xoa/{productId}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/thanh-toan', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/don-hang', [OrderController::class, 'index'])->name('orders.index')->middleware('auth');
Route::get('/don-hang/{id}', [OrderController::class, 'show'])->name('orders.show');

Route::middleware('auth')->group(function () {
    Route::get('/cai-dat', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/cai-dat', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/cai-dat/doi-mat-khau', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/cai-dat/doi-avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/san-pham/binh-luan', [ProductCommentController::class, 'store'])->name('comments.store');
});

// Admin (admin + nhân viên: chỉ đơn hàng; admin: đủ danh mục, sản phẩm, tài khoản)
Route::middleware(['auth', 'admin.or.employee'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/don-hang', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/don-hang/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/don-hang/{order}/trang-thai', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::get('/tai-khoan', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/tai-khoan/{user}/sua', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/tai-khoan/{user}', [AdminUserController::class, 'update'])->name('users.update');
});
