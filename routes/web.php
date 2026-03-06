<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Student\StudentAuthController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\OrderController;
use App\Http\Controllers\Student\CartController;

// Public welcome page
Route::get('/', function () { return view('welcome'); });

// ─── Student Auth ───────────────────────────────────────────
Route::get('/login', [StudentAuthController::class, 'showLogin'])->name('student.login');
Route::post('/login', [StudentAuthController::class, 'login']);
Route::get('/register', [StudentAuthController::class, 'showRegister'])->name('student.register');
Route::post('/register', [StudentAuthController::class, 'register']);
Route::post('/logout', [StudentAuthController::class, 'logout'])->name('student.logout');

// ─── Student Dashboard & Menu ───────────────────────────────
Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
Route::get('/menu', [StudentDashboardController::class, 'menu'])->name('student.menu');

// ─── Cart ───────────────────────────────────────────────────
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// ─── Orders ─────────────────────────────────────────────────
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/{id}/track', [OrderController::class, 'track'])->name('orders.track');

// ─── Admin Auth ──────────────────────────────────────────────
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// ─── Admin Dashboard ─────────────────────────────────────────
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

// ─── Admin Menu Management ───────────────────────────────────
Route::get('/admin/menu', [MenuController::class, 'index'])->name('admin.menu.index');
Route::get('/admin/menu/create', [MenuController::class, 'create'])->name('admin.menu.create');
Route::post('/admin/menu', [MenuController::class, 'store'])->name('admin.menu.store');
Route::get('/admin/menu/{id}/edit', [MenuController::class, 'edit'])->name('admin.menu.edit');
Route::put('/admin/menu/{id}', [MenuController::class, 'update'])->name('admin.menu.update');
Route::delete('/admin/menu/{id}', [MenuController::class, 'destroy'])->name('admin.menu.destroy');
Route::post('/admin/menu/{id}/toggle', [MenuController::class, 'toggleAvailability'])->name('admin.menu.toggle');

// ─── Admin Order Management ──────────────────────────────────
Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
Route::get('/admin/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
Route::post('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');

// ─── Admin Sales Reports ─────────────────────────────────────
Route::get('/admin/sales', [SalesController::class, 'index'])->name('admin.sales.index');
Route::get('/admin/sales/daily', [SalesController::class, 'daily'])->name('admin.sales.daily');