<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function (): void {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/products/report', [AdminDashboardController::class, 'productReport'])->name('products.report');
    Route::get('/products/report/pdf', [AdminDashboardController::class, 'downloadProductReport'])->name('products.report.pdf');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class);
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [AdminTransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [AdminTransactionController::class, 'store'])->name('transactions.store');
    Route::patch('/transactions/{transaction}/status', [AdminTransactionController::class, 'updateStatus'])->name('transactions.status');
    Route::delete('/transactions/{transaction}', [AdminTransactionController::class, 'destroy'])->name('transactions.destroy');
});

Route::redirect('/index.php', '/');
Route::redirect('/login.php', '/login');
Route::redirect('/register.php', '/register');
Route::redirect('/admin.php', '/admin/dashboard');
Route::redirect('/products.php', '/admin/products');
Route::redirect('/categories.php', '/admin/categories');
Route::redirect('/transaction.php', '/admin/transactions');
Route::redirect('/user-dashboard.php', '/user/dashboard');
Route::get('/checkout.php', fn (Request $request) => redirect()->route('user.checkout', $request->only('product_id')));
Route::get('/products-entry.php', fn (Request $request) => $request->filled('edit')
    ? redirect()->route('admin.products.edit', $request->integer('edit'))
    : redirect()->route('admin.products.create'));
Route::get('/categories-entry.php', fn (Request $request) => $request->filled('edit')
    ? redirect()->route('admin.categories.edit', $request->integer('edit'))
    : redirect()->route('admin.categories.create'));
Route::redirect('/transaction-entry.php', '/admin/transactions/create');
Route::redirect('/laporan-produk.php', '/admin/products/report');
