<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Borrower\CatalogController;
use App\Http\Controllers\Borrower\LoanController as BorrowerLoanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('borrower.catalog');
})->name('home');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Peminjam / Staf
Route::middleware(['auth', 'role:peminjam'])->group(function () {
    Route::get('/katalog', [CatalogController::class, 'index'])->name('borrower.catalog');
    Route::get('/peminjaman', [BorrowerLoanController::class, 'index'])->name('borrower.loans.index');
    Route::get('/peminjaman/ajukan', [BorrowerLoanController::class, 'create'])->name('borrower.loans.create');
    Route::post('/peminjaman', [BorrowerLoanController::class, 'store'])->name('borrower.loans.store');
    Route::get('/peminjaman/{loan}', [BorrowerLoanController::class, 'show'])->name('borrower.loans.show');
});

// Panel Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('items', ItemController::class);

        Route::get('loans', [AdminLoanController::class, 'index'])->name('loans.index');
        Route::get('loans/{loan}', [AdminLoanController::class, 'show'])->name('loans.show');
        Route::post('loans/{loan}/approve', [AdminLoanController::class, 'approve'])->name('loans.approve');
        Route::post('loans/{loan}/reject', [AdminLoanController::class, 'reject'])->name('loans.reject');
        Route::post('loans/{loan}/return', [AdminLoanController::class, 'returnLoan'])->name('loans.return');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    });
