<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController,
    TeacherController,
    PublicController,
    PostController,
    PpdbController,
    GalleryController,
    DashboardController // <--- Tambahkan Import Ini
};

/*
|--------------------------------------------------------------------------
| 1. HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('home');

Route::prefix('profil')->group(function () {
    Route::get('/sejarah', [PublicController::class, 'history'])->name('profil.sejarah');
    Route::get('/visi-misi', [PublicController::class, 'visiMisi'])->name('profil.visimisi');
});

Route::get('/guru', [PublicController::class, 'teachers'])->name('public.teachers');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('public.gallery');
Route::get('/berita', [PublicController::class, 'news'])->name('public.news');
Route::get('/berita/{slug}', [PublicController::class, 'show'])->name('berita.show');

Route::prefix('ppdb')->group(function() {
    Route::get('/', [PpdbController::class, 'index'])->name('ppdb.index');
    Route::post('/', [PpdbController::class, 'store'])->name('ppdb.store');
    Route::get('/sukses/{no_daftar}', [PpdbController::class, 'success'])->name('ppdb.success');
});

/*
|--------------------------------------------------------------------------
| 2. HALAMAN ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    
    // Dashboard (Sekarang menggunakan Controller agar datanya real)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('teachers', TeacherController::class);
    Route::resource('posts', PostController::class);
    Route::resource('galleries', GalleryController::class);

    Route::get('/ppdb', [PpdbController::class, 'data'])->name('admin.ppdb');
    Route::delete('/ppdb/{id}', [PpdbController::class, 'destroy'])->name('ppdb.destroy');
});

/*
|--------------------------------------------------------------------------
| 3. SYSTEM
|--------------------------------------------------------------------------
*/
// Redirect /dashboard lama ke yang baru
Route::get('/dashboard', function () {
    return redirect()->route('dashboard'); 
})->middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';