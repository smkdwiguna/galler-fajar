<?php

use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PhotoInteractionController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery.index');
Route::get('/galeri/{album:slug}', [PublicController::class, 'album'])->name('gallery.album');
Route::post('/galeri/foto/{photo}/suka', [PhotoInteractionController::class, 'toggleLike'])
    ->middleware('throttle:60,1')
    ->name('gallery.photos.like');
Route::post('/galeri/foto/{photo}/komentar', [PhotoInteractionController::class, 'storeComment'])
    ->middleware('throttle:20,1')
    ->name('gallery.photos.comment');
Route::inertia('/tentang', 'public/About')->name('about');
Route::inertia('/kontak', 'public/Contact')->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('galeri', [GalleryAlbumController::class, 'index'])->name('galeri.index');
        Route::get('galeri/create', [GalleryAlbumController::class, 'create'])->name('galeri.create');
        Route::post('galeri', [GalleryAlbumController::class, 'store'])->name('galeri.store');
        Route::get('galeri/{album:slug}/edit', [GalleryAlbumController::class, 'edit'])->name('galeri.edit');
        Route::put('galeri/{album:slug}', [GalleryAlbumController::class, 'update'])->name('galeri.update');
        Route::delete('galeri/{album:slug}', [GalleryAlbumController::class, 'destroy'])->name('galeri.destroy');

        Route::get('galeri/{album:slug}/fotos', [GalleryPhotoController::class, 'index'])->name('galeri.photos');
        Route::post('galeri/{album:slug}/fotos', [GalleryPhotoController::class, 'store'])->name('galeri.photos.store');
        Route::patch('galeri/{album:slug}/fotos/{photo}', [GalleryPhotoController::class, 'update'])->name('galeri.photos.update');
        Route::delete('galeri/{album:slug}/fotos/{photo}', [GalleryPhotoController::class, 'destroy'])->name('galeri.photos.destroy');
    });
});

require __DIR__.'/settings.php';
