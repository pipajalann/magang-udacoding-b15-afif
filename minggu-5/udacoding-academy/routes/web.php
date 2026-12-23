<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\Mentor\ArticleController as MentorArticleController;
use App\Http\Controllers\Mentor\CourseController as MentorCourseController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');

Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/{course}', [KelasController::class, 'show'])->name('kelas.show');

Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{article}', [ArtikelController::class, 'show'])->name('artikel.show');

Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PageController::class, 'kirimKontak'])->name('kontak.kirim');

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/lupa-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:6,1')->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// Fitur User Login (Logout, Verifikasi Email, Edit Profil + Ganti Password)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
});

// Panel Peserta: Kelas Saya & Daftar Kelas
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/kelas-saya', [EnrollmentController::class, 'index'])->name('peserta.kelas-saya');
    Route::post('/kelas/{course}/daftar', [EnrollmentController::class, 'store'])->name('peserta.daftar');
    Route::delete('/kelas/{course}/batal', [EnrollmentController::class, 'destroy'])->name('peserta.batal');
});

// Panel Mentor (juga bisa diakses Admin): Kelola Artikel Milik Sendiri & Edit Kelas Milik Sendiri
Route::middleware(['auth', 'role:mentor,admin'])
    ->prefix('mentor')
    ->name('mentor.')
    ->group(function () {
        Route::get('/courses', [MentorCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/{course}/edit', [MentorCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [MentorCourseController::class, 'update'])->name('courses.update');

        Route::resource('articles', MentorArticleController::class)->except(['show']);
    });

// Panel Admin (wajib role:admin -> peserta/mentor yang coba akses akan ditolak 403 kustom)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.alt');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::patch('/users/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.status');

        Route::get('/courses/sampah', [AdminCourseController::class, 'trash'])->name('courses.trash');
        Route::patch('/courses/{id}/restore', [AdminCourseController::class, 'restore'])->name('courses.restore');
        Route::delete('/courses/{id}/force-delete', [AdminCourseController::class, 'forceDelete'])->name('courses.force-delete');

        Route::resource('courses', AdminCourseController::class);
    });
