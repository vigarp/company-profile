<?php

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

// Menu 4: Kontak / Contact Us
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'sendContact'])->name('contact.send');
