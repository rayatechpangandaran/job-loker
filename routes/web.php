<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\AboutWebController;
use App\Http\Controllers\MitraUsahaController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UsahaVerificationController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\MitraController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/lamaran', [HomeController::class, 'lamaranSaya'])->name('lamaran');
Route::get('/lamaranDetail', [HomeController::class, 'lamaranDetail'])->name('lamaranDetail');
Route::get('/applyNow', [HomeController::class, 'applyLamaran'])->name('applyNow');
Route::get('/mitraList', [HomeController::class, 'mitraList'])->name('mitraList'); 
// AUTH
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/register-usaha', [MitraUsahaController::class, 'store'])
    ->name('register.usaha');
    Route::get('/forgot-password', [AuthController::class, 'forgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetUpdate'])->name('password.update');

});


Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

    Route::get('/dashboard', fn () => view('superadmin.dashboard'))
        ->name('dashboard');

    // ===== VERIFIKASI USAHA =====
    Route::get('/usaha', [UsahaVerificationController::class, 'index'])
        ->name('usaha.index');

    Route::get('/usaha/{id}', [UsahaVerificationController::class, 'show'])
        ->name('usaha.show');

    Route::post('/usaha/{id}/approve', [UsahaVerificationController::class, 'approve'])
        ->name('usaha.approve');

    Route::post('/usaha/{id}/reject', [UsahaVerificationController::class, 'reject'])
        ->name('usaha.reject');
    //mitra
    
});

Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->group(function () {
    Route::resource('mitra', MitraController::class)->except([]);
});

Route::middleware(['auth', 'role:admin_usaha'])
    ->prefix('admin_usaha')
    ->name('admin_usaha.')
    ->group(function () {

    Route::get('/dashboard', fn () => view('admin_usaha.dashboard'))
        ->name('dashboard');

    Route::get('/lowongan', [LowonganController::class, 'index'])
        ->name('lowongan.index');
    Route::get('/lowonganCreate', [LowonganController::class, 'create'])
        ->name('lowongan.create');
    Route::get('/lowonganDetail', [LowonganController::class, 'show'])
        ->name('lowongan.detail');

});


Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleController::class, 'callback']);    
Route::get('/dashboard', [HomeController::class, 'loginComplete'])
    ->middleware('auth')
    ->name('dashboard');
Route::get('/verify', [AuthController::class, 'showVerify'])->name('verify.form');
Route::post('/verify', [AuthController::class, 'verifyCode'])->name('verify.code');


    
// PUBLIC FAQ
Route::get('/faq', [FAQController::class, 'index'])
    ->name('faq.index');
// SUPERADMIN FAQ
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->group(function () {
    Route::resource('faqs', FAQController::class)->except(['show']);
});

// PUBLIC ARTIKEL
Route::get('/articles', [ArticleController::class, 'publicIndex'])
    ->name('public.articles.index');

Route::get('/articles/{slug}', [ArticleController::class, 'publicShow'])
    ->name('public.articles.show');
   

// SUPERADMIN ARTIKEL
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->group(function () {
    Route::resource('articles', ArticleController::class)->except([]);
});

Route::middleware(['auth'])->group(function() {
    Route::post('/article/{id}/like', [ArticleController::class, 'toggleLike'])->name('article.like');
    Route::post('/article/{id}/bookmark', [ArticleController::class, 'toggleBookmark'])->name('article.bookmark');
});

//KHUSUS ANU LOGIN ARTIKEL
Route::middleware(['auth'])->group(function () {
    Route::get('/my/likes', [ArticleController::class, 'myLikes'])
        ->name('public.articles.myLikes');

    Route::get('/my/bookmarks', [ArticleController::class, 'myBookmarks'])
        ->name('public.articles.myBookmarks');
});




/* =======================
| PUBLIC
======================= */
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/* =======================
| ADMIN
======================= */
Route::prefix('superadmin')
    ->middleware(['auth', 'role:superadmin'])
    ->group(function () {

    Route::get('/contacts', [ContactController::class, 'adminIndex'])
        ->name('superadmin.contacts.index');

    Route::get('/contacts/{contact}', [ContactController::class, 'show'])
        ->name('superadmin.contacts.show');

    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])
        ->name('superadmin.contacts.destroy');
});


// PUBLIC
Route::get('/about', [AboutWebController::class, 'show'])->name('about.index');

// SUPERADMIN
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::get('/about', [AboutWebController::class, 'index'])->name('about.index');
        Route::get('/about/edit', [AboutWebController::class, 'edit'])->name('about.edit');
        Route::put('/about/update', [AboutWebController::class, 'update'])->name('about.update');
    });