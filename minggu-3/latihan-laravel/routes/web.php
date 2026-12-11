<?php

use App\Http\Controllers\LatihanController;
use App\Http\Controllers\PesertaController;
use Illuminate\Support\Facades\Route;

// Route dasar GET + Named Route
Route::get('/', [LatihanController::class, 'beranda'])->name('beranda');

// Route Group dengan Prefix "/latihan" dan Prefix Nama "latihan."
Route::prefix('latihan')->name('latihan.')->group(function () {
    // Route parameter opsional ({nama?})
    Route::get('/sapa/{nama?}', [LatihanController::class, 'sapa'])->name('sapa');

    // Route dasar GET & POST untuk form kontak (@csrf)
    Route::get('/kontak', [LatihanController::class, 'kontak'])->name('kontak');
    Route::post('/kontak', [LatihanController::class, 'kirimKontak'])->name('kontak.kirim');

    // Resource Controller (otomatis membuat 7 route CRUD + parameter wajib {id})
    Route::resource('peserta', PesertaController::class)->parameters(['peserta' => 'id']);
});
