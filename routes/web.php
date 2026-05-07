<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SellerController as AdminSellerController;
use App\Http\Controllers\Admin\BuyerController as AdminBuyerController;
use App\Http\Controllers\Seller\Auth\SellerAuthController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboard;
use App\Http\Controllers\Seller\ProductController;

// Root
Route::get('/', fn() => redirect('/admin/login'));

// ══════════════════════════════════════════
// ADMIN ROUTES
// ══════════════════════════════════════════
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('login',  [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminLoginController::class, 'login'])->name('login.post');
    Route::post('logout',[AdminLoginController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        Route::resource('sellers', AdminSellerController::class);
        Route::patch('sellers/{seller}/toggle-status', [AdminSellerController::class, 'toggleStatus'])
             ->name('sellers.toggle-status');

        Route::resource('buyers', AdminBuyerController::class);
    });
});

// ══════════════════════════════════════════
// SELLER ROUTES
// ══════════════════════════════════════════
Route::prefix('seller')->name('seller.')->group(function () {

    // Public: cek nama kantin
    Route::get('check-kantin', function(\Illuminate\Http\Request $request) {
        $taken = \App\Models\Kantin::where('name', $request->name)->exists();
        return response()->json(['taken' => $taken]);
    })->name('check-kantin');

    // Auth
    Route::get('login',     [SellerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login',    [SellerAuthController::class, 'login'])->name('login.post');
    Route::get('register',  [SellerAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [SellerAuthController::class, 'register'])->name('register.post');
    Route::post('logout',   [SellerAuthController::class, 'logout'])->name('logout');

    // Protected
    // Protected
Route::middleware('seller')->group(function () {
    Route::get('dashboard', [SellerDashboard::class, 'index'])->name('dashboard');

    // Ganti resource products dengan manual routes
    Route::get('products',              [ProductController::class, 'index'])->name('products.index');
    Route::get('products/create',       [ProductController::class, 'create'])->name('products.create');
    Route::post('products',             [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}',    [ProductController::class, 'show'])->name('products.show');
    Route::get('products/{product}/edit',   [ProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{product}',        [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}',     [ProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('products/{product}/toggle', [ProductController::class, 'toggleAvailability'])
         ->name('products.toggle');

    Route::get('kantin/settings',  [SellerDashboard::class, 'kantinSettings'])->name('kantin.settings');
    Route::put('kantin/settings',  [SellerDashboard::class, 'updateKantin'])->name('kantin.update');
    Route::patch('kantin/toggle',  [SellerDashboard::class, 'toggleKantin'])->name('kantin.toggle');

    Route::get('orders',                   [App\Http\Controllers\Seller\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}',           [App\Http\Controllers\Seller\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status',  [App\Http\Controllers\Seller\OrderController::class, 'updateStatus'])->name('orders.status');
});
});