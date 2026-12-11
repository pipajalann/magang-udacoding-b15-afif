<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller biasa untuk latihan route GET/POST, parameter opsional, dan kirim data ke Blade.
 */
class LatihanController extends Controller
{
    public function beranda(): View
    {
        $judul = 'Latihan Routing, Controller & Blade';
        $materi = [
            ['judul' => 'Routing & Prefix', 'ket' => 'Route GET/POST, parameter wajib & opsional, named route, dan route group.'],
            ['judul' => 'Controller & Resource', 'ket' => 'Memisahkan logika di Controller biasa dan Resource Controller (7 aksi CRUD).'],
            ['judul' => 'Blade & Component', 'ket' => 'Layout <x-layout>, slot, @include, @if, @foreach, @forelse, dan @csrf.'],
            ['judul' => 'Halaman 404 Kustom', 'ket' => 'Tampilan khusus di resources/views/errors/404.blade.php saat URL tidak ditemukan.'],
        ];

        // Mengirim data ke View menggunakan compact()
        return view('latihan.beranda', compact('judul', 'materi'));
    }

    /**
     * Demo route parameter opsional: /latihan/sapa/{nama?}
     */
    public function sapa(?string $nama = null): View
    {
        $namaTampil = $nama ?? 'Tamu';
        $pakaiDefault = $nama === null;

        // Mengirim data ke View menggunakan with()
        return view('latihan.sapa')
            ->with('nama', $namaTampil)
            ->with('pakaiDefault', $pakaiDefault);
    }

    public function kontak(): View
    {
        return view('latihan.kontak');
    }

    /**
     * Demo route POST + validasi + proteksi @csrf.
     */
    public function kirimKontak(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'  => ['required', 'min:3'],
            'pesan' => ['required', 'min:5'],
        ], [
            'nama.required'  => 'Nama wajib diisi.',
            'nama.min'       => 'Nama minimal 3 karakter.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min'      => 'Pesan minimal 5 karakter.',
        ]);

        return redirect()
            ->route('latihan.kontak')
            ->with('sukses', "Terima kasih, {$validated['nama']}! Pesanmu sudah diterima via POST + @csrf.");
    }
}
