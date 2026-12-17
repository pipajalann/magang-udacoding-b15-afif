<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (membaca dari MySQL via Eloquent)
Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');

Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/{course}', [KelasController::class, 'show'])->name('kelas.show');

Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{article}', [ArtikelController::class, 'show'])->name('artikel.show');

Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PageController::class, 'kirimKontak'])->name('kontak.kirim');

// Panel Admin Sederhana: CRUD Katalog Kelas + Halaman Sampah (Soft Delete)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/courses/sampah', [AdminCourseController::class, 'trash'])->name('courses.trash');
    Route::patch('/courses/{id}/restore', [AdminCourseController::class, 'restore'])->name('courses.restore');
    Route::delete('/courses/{id}/force-delete', [AdminCourseController::class, 'forceDelete'])->name('courses.force-delete');

    Route::resource('courses', AdminCourseController::class);
});
