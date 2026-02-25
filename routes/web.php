<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ContactController;

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Sekolah
Route::group(['prefix' => 'profil', 'as' => 'profile.'], function () {
    Route::get('/', [ProfileController::class, 'show'])->name('show');
    Route::get('/guru', [ProfileController::class, 'staff'])->name('staff');
    Route::get('/fasilitas', [ProfileController::class, 'facilities'])->name('facilities');
    Route::get('/prestasi', [ProfileController::class, 'achievements'])->name('achievements');
});

// Berita
Route::group(['prefix' => 'berita', 'as' => 'news.'], function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/{news:slug}', [NewsController::class, 'show'])->name('show');
});

// Pengumuman
Route::group(['prefix' => 'pengumuman', 'as' => 'announcements.'], function () {
    Route::get('/', [AnnouncementController::class, 'index'])->name('index');
    Route::get('/kalender', [AnnouncementController::class, 'calendar'])->name('calendar');
});

// Galeri
Route::group(['prefix' => 'galeri', 'as' => 'gallery.'], function () {
    Route::get('/', [GalleryController::class, 'index'])->name('index');
    Route::get('/{gallery}', [GalleryController::class, 'show'])->name('show');
});

// Pendaftaran
Route::group(['prefix' => 'pendaftaran', 'as' => 'registration.'], function () {
    Route::get('/', [RegistrationController::class, 'form'])->name('form');
    Route::post('/submit', [RegistrationController::class, 'submit'])->name('submit');
    Route::get('/sukses', [RegistrationController::class, 'success'])->name('success');
});

// Hubungi Kami
Route::group(['prefix' => 'hubungi', 'as' => 'contact.'], function () {
    Route::get('/', [ContactController::class, 'form'])->name('form');
    Route::post('/submit', [ContactController::class, 'submit'])->name('submit');
});
