<?php
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;


Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::post('/contact/store', [\App\Http\Controllers\ContactController::class, 'store'])
     ->name('contact.store');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// =========================
// Public Home Route
// =========================
Route::get('/', function () {
    $featuredProducts = \App\Models\Product::with('category')
        ->where('is_active', true)
        ->orderBy('created_at', 'desc')
        ->take(12)
        ->get();

    $categories = \App\Models\Category::where('is_active', true)->take(6)->get();

    return view('welcome', compact('featuredProducts', 'categories'));
})->name('home');

// =========================
// Public Product Routes
// =========================
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// =========================
// Public Category Routes
// =========================
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// =========================
// Public Pages
// =========================
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

// =========================
// Authentication Routes
// =========================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =========================
// Authenticated User Routes
// =========================
Route::middleware('auth')->group(function () {
    // Product Selling
    Route::get('/sell', [ProductController::class, 'sell'])->name('products.sell');
    Route::post('/sell', [ProductController::class, 'storeForSale'])->name('products.store-for-sale');
    Route::get('/my-products', [ProductController::class, 'myProducts'])->name('products.my-products');
    Route::get('/my-products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/my-products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/my-products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout Routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Payment Routes
    Route::get('/payment/{orderId}', [PaymentController::class, 'processPayPalPayment'])->name('payment.process');
    Route::post('/payment/cash-on-delivery/{orderId}', [PaymentController::class, 'processCashOnDelivery'])->name('payment.cod');
    Route::post('/payment/cancel/{orderId}', [PaymentController::class, 'cancelPayment'])->name('payment.cancel');
    Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/cancel', [PaymentController::class, 'paymentCancel'])->name('payment.paypal-cancel');

    // Orders & Receipts
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/receipt', [ReceiptController::class, 'show'])->name('orders.receipt');
    Route::get('/orders/{id}/receipt/download', [ReceiptController::class, 'download'])->name('orders.receipt.download');
    Route::get('/orders/{id}/receipt/print', [ReceiptController::class, 'print'])->name('orders.receipt.print');
    Route::get('/orders/{id}/receipt/pdf', [ReceiptController::class, 'pdf'])->name('orders.receipt.pdf');
    Route::post('/orders/{id}/receipt/email', [ReceiptController::class, 'email'])->name('orders.receipt.email');
    Route::get('/orders/{id}/receipt/json', [ReceiptController::class, 'json'])->name('orders.receipt.json');

    // User Profile
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.show');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change.form');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.change');
});

// =========================
// OTP Password Reset (Guest)
// =========================
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'requestOtp'])->name('password.request.otp');
    Route::get('/verify-otp', [PasswordResetController::class, 'showVerifyForm'])->name('password.verify.form');
    Route::post('/verify-otp', [PasswordResetController::class, 'verifyOtp'])->name('password.verify.otp');
    Route::post('/resend-otp', [PasswordResetController::class, 'resendOtp'])->name('password.resend.otp');
    Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.reset');
});

// =========================
// Admin Routes
Route::prefix('admin')->middleware(['auth','admin'])->group(function() {
    Route::patch('/orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])
         ->name('admin.orders.updateStatus');
});
Route::post('/contact/send', [ContactController::class, 'store'])->name('contact.send');

// =========================
Route::prefix('admin')->middleware(['auth', AdminMiddleware::class])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');

    // Products
    Route::get('products/{id}/delete', [ProductController::class, 'adminDestroy'])->name('products.destroy');
    Route::resource('products', ProductController::class)->except(['destroy']);

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Orders
    Route::get('orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::get('orders/{id}', [OrderController::class, 'adminShow'])->name('orders.show');
    Route::put('orders/{id}/status', [OrderController::class, 'adminUpdateStatus'])->name('orders.update-status');
    Route::put('orders/{id}/payment-status', [OrderController::class, 'adminUpdatePaymentStatus'])->name('orders.update-payment-status');
});

// =========================
// API / AJAX Routes
// =========================
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/cart/count', [CartController::class, 'getCartCount'])->middleware('auth')->name('cart.count');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->middleware('auth')->name('cart.add');
});

// =========================
// Fallback
// =========================
Route::fallback(function () {
    return view('errors.404');
});
