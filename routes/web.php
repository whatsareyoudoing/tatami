<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountOrderController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Backend\ArticleController as BackendArticleController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/produk', [ShopController::class, 'index'])->name('shop.index');
Route::get('/produk/{slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/tentang', function () {
    return view('frontend/tentang');
});
Route::get('/artikel', [ArticleController::class, 'index'])->name('blog.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('blog.show');
Route::get('/kontak', function () {
    return view('frontend/kontak');
});
// Form "Hubungi Kami" -> email toko (maksimal 5 pesan per menit, mencegah spam)
Route::post('/kontak', [ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/custom-tatami', function () {
    return view('frontend/custom');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    // Maksimal 5 percobaan login per menit, mencegah tebak-tebakan password
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    // Pendaftaran customer (batas per IP diatur di RegisterController)
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // Lupa password: link untuk membuat password baru dikirim ke email (berlaku 60 menit, lihat config/auth.php)
    Route::get('/lupa-password', [PasswordResetController::class, 'index'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'send'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/atur-ulang-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/atur-ulang-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Verifikasi email dengan kode 6 digit
    Route::get('/verifikasi-email', [EmailVerificationController::class, 'index'])->name('verification.notice');
    Route::post('/verifikasi-email', [EmailVerificationController::class, 'verify'])->middleware('throttle:10,1')->name('verification.verify');
    Route::post('/verifikasi-email/kirim-ulang', [EmailVerificationController::class, 'resend'])->name('verification.resend');
    Route::post('/verifikasi-email/batal', [EmailVerificationController::class, 'cancel'])->name('verification.cancel');

    // Akun Saya (customer). 'verified': yang belum memasukkan kode diarahkan ke halaman verifikasi.
    Route::middleware('verified')->group(function () {
        Route::get('/akun', [AccountController::class, 'index'])->name('account.index');
        Route::get('/akun/ubah', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/akun/profil', [AccountController::class, 'updateProfile'])->name('account.profile');
        Route::put('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password');

        // Tombol "Masuk untuk membeli": setelah login kembali ke halaman produk
        Route::get('/produk/{slug}/beli', [ShopController::class, 'buy'])->name('shop.buy');

        // Keranjang
        Route::middleware('can:manage_cart')->group(function () {
            Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
            Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
            Route::patch('/keranjang/{item}', [CartController::class, 'update'])->name('cart.update');
            Route::delete('/keranjang/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
        });

        // Checkout
        Route::middleware('can:checkout')->group(function () {
            Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
            Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
        });

        // Pesanan Saya (URL memakai nomor pesanan, bukan id)
        Route::get('/akun/pesanan', [AccountOrderController::class, 'index'])->name('account.orders');
        Route::get('/akun/pesanan/{order:order_number}', [AccountOrderController::class, 'show'])->name('account.orders.show');
        Route::post('/akun/pesanan/{order:order_number}/batal', [AccountOrderController::class, 'cancel'])->name('account.orders.cancel');
    });

    // Panel admin: hanya role yang punya permission access_admin (admin, editor).
    // Customer yang membuka URL di bawah ini mendapat 403.
    Route::middleware('can:access_admin')->group(function () {
        // Dashboard = ringkasan + daftar transaksi. Status pesanan diubah lewat popup di dashboard.
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::patch('orders/{order}/ship', [OrderController::class, 'ship'])->name('order.ship');
        Route::patch('orders/{order}/complete', [OrderController::class, 'complete'])->name('order.complete');
        Route::patch('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');

        // Permission per aksi diatur di method middleware() masing-masing controller
        Route::resource('users', UserController::class)->except('show')->names('user');

        Route::get('customers', [CustomerController::class, 'index'])->name('customer.index');
        Route::patch('customers/{customer}/block', [CustomerController::class, 'block'])->name('customer.block');
        Route::patch('customers/{customer}/unblock', [CustomerController::class, 'unblock'])->name('customer.unblock');

        Route::resource('categories', CategoryController::class)->except('show')->names('category');
        Route::resource('products', ProductController::class)->except('show')->names('product');

        // Upload gambar dari CKEditor (dibatasi 30 upload per menit)
        Route::post('articles/upload-image', [BackendArticleController::class, 'uploadImage'])->middleware('throttle:30,1')->name('article.upload-image');
        Route::resource('articles', BackendArticleController::class)->except('show')->names('article');
    });
});
