// ✅ CORRECT — routes/web.php
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminOrderController;

// Redirect root to login
Route::get('/', fn() => redirect()->route('login'));

// Auth Routes
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.post');



Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/products',         [ProductController::class, 'index'])->name('products.index');

    Route::get('/cart',             [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add',        [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update',     [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove',     [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/cart/count',       [CartController::class, 'count'])->name('cart.count');

    Route::post('/checkout',        [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/orders',           [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}',   [OrderController::class, 'show'])->name('orders.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders',                    [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}',            [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status',    [AdminOrderController::class, 'updateStatus'])->name('orders.status');
});