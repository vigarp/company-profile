<?php

use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminCompanyProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Menu 1: Beranda / Home
Route::get('/', [PageController::class, 'home'])->name('home');

// Menu 2: Tentang Kami / About Us
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/about', [PageController::class, 'about']);

// Menu 3: Layanan (Objek Utama) / Services Catalog & Detail
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Menu Publik Tambahan: Artikel & Galeri
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');

// Menu 4: Kontak / Contact Us
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'sendContact'])->name('contact.send');

// Autentikasi Admin Manual (Session & Hash)
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.process');
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// Route Admin (Dilindungi Middleware auth)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('services/pdf', [AdminServiceController::class, 'cetakPdf'])->name('services.pdf');
    Route::resource('services', AdminServiceController::class)->except('show');
    Route::resource('articles', AdminArticleController::class)->except('show');
    Route::resource('galleries', AdminGalleryController::class)->except('show');

    Route::get('profile', [AdminCompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [AdminCompanyProfileController::class, 'update'])->name('profile.update');
});
