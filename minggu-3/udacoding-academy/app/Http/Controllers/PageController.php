<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Tim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function beranda(): View
    {
        $keunggulan = [
            ['angka' => '01', 'judul' => 'Kurikulum Terstruktur', 'ket' => 'Materi runtut dari dasar sampai membangun aplikasi nyata tanpa melompati fondasi.'],
            ['angka' => '02', 'judul' => 'Mentor Praktisi', 'ket' => 'Setiap tugas dan proyek direview langsung agar kode rapi dan sesuai standar industri.'],
            ['angka' => '03', 'judul' => 'Berbasis Portofolio', 'ket' => 'Setiap modul ditutup dengan proyek nyata yang bisa kamu tampilkan di GitHub.'],
            ['angka' => '04', 'judul' => 'Alur Kerja Tim Nyata', 'ket' => 'Terbiasa menggunakan Git branch, Pull Request, dan kolaborasi antar divisi.'],
        ];

        $kelasUnggulan = Kelas::unggulan();

        return view('beranda', compact('keunggulan', 'kelasUnggulan'));
    }

    public function tentang(): View
    {
        $timeline = Tim::timeline();
        $tim      = Tim::anggota();

        return view('tentang', compact('timeline', 'tim'));
    }

    public function kontak(): View
    {
        return view('kontak');
    }

    public function kirimKontak(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'  => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'pesan' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'nama.min'       => 'Nama minimal terdiri dari 3 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min'      => 'Pesan minimal terdiri dari 10 karakter.',
        ]);

        return redirect()
            ->route('kontak')
            ->with('sukses', "Terima kasih, {$validated['nama']}! Pesan kamu ({$validated['email']}) berhasil divalidasi dan diterima.");
    }
}
