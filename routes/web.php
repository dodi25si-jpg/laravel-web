<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\HomeController as CustomerHomeController;
use App\Http\Controllers\Customer\MenuController as CustomerMenuController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Guest\AuthController;
use App\Http\Controllers\Guest\GuestController;
use App\Http\Controllers\Guest\PasswordResetController;
use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Route;

// Route untuk menampilkan halaman utama/form (GET)
Route::get('/home', function () {
    return view('home');
});

// Route untuk memproses form (POST)
Route::post('/question/store', [QuestionController::class, 'store'])->name('question.store');

Route::get('/dodi', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});

Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: '.$param1;
});

Route::get('/about', function () {
    return view('halaman-about');
});

Route::get('/mahasiswa/{profil}', function ($profil) {
    if ($profil == 'detail') {
        return view('halaman-mahasiswa-profil');
    } elseif ($profil == 'profil') {
        return view('halaman-mahasiswa-profil');
    }

    abort(404);
});

Route::get('/welcome', function () {
    return view('welcome');
});

// guest (partial view) - Home, Login, Register
Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/Guest', fn () => redirect('/'));

// Hanya untuk tamu (belum login). User yang sudah login akan diarahkan ke dashboard sesuai role.
Route::middleware('guest')->group(function () {
    Route::get('/auth', [GuestController::class, 'login'])->name('auth');
    Route::post('/auth', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('auth.login');
    Route::get('/register', [GuestController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

    // Lupa & reset password
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
});

// Reset password: boleh dibuka walau masih login (tautan dari email)
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

// Profil, kirim tautan ganti password, dan cek notifikasi
Route::middleware('auth')->group(function () {
    Route::post('/profil/password-link', [\App\Http\Controllers\Customer\ProfileController::class, 'passwordLink'])->middleware('throttle:3,1')->name('profile.password-link');
    Route::get('/notifikasi/pesanan', \App\Http\Controllers\OrderFeedController::class)->name('orders.feed');
});

// Logout hanya untuk yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==================== AREA ADMIN (wajib login + role admin) ====================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/Admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // Profil saya - update foto profil (single upload)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');

    // admin - CRUD (Product, Category, Customer, User)
    Route::resource('product', ProductController::class)->except('show');
    Route::resource('category', CategoryController::class)->except('show');
    Route::resource('customer', CustomerController::class)->except('show');
    Route::resource('user', UserController::class)->except('show');

    // admin - CRUD baru (tugas Eloquent vs Query Builder)
    Route::resource('order', OrderController::class)->except('show');   // Query Builder
    Route::resource('review', ReviewController::class)->except('show'); // Eloquent
});

// ==================== AREA PELANGGAN (wajib login + role customer) ====================
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/beranda', [CustomerHomeController::class, 'index'])->name('customer.home');
    Route::get('/menu', [CustomerMenuController::class, 'index'])->name('customer.menu');   // search + filter + pagination

    Route::get('/pesanan-saya', [CustomerOrderController::class, 'index'])->name('customer.orders');
    Route::post('/pesan', [CustomerOrderController::class, 'store'])->name('customer.order.store');
    Route::patch('/pesanan-saya/{id}/batal', [CustomerOrderController::class, 'cancel'])->name('customer.order.cancel');

    Route::get('/profil-saya', [\App\Http\Controllers\Customer\ProfileController::class, 'edit'])->name('customer.profile');
    Route::put('/profil-saya', [\App\Http\Controllers\Customer\ProfileController::class, 'update'])->name('customer.profile.save');

    Route::post('/ulasan', [CustomerReviewController::class, 'store'])->name('customer.review.store');
});

Route::get('/auth/redirect-google',
    [AuthController::class, 'redirectToGoogle']
)->name('redirect.google');

Route::get('/google/callback',
    [AuthController::class, 'handleGoogleCallback']
)->name('google.callback');
