<?php

namespace App\Http\Controllers;

use App\Data\PesertaData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Resource Controller (7 method standar CRUD) dengan data array dari PesertaData.
 */
class PesertaController extends Controller
{
    public function index(Request $request): View
    {
        $divisiDipilih = trim((string) $request->query('divisi', ''));
        $daftarPeserta = PesertaData::all();

        if ($divisiDipilih !== '') {
            $daftarPeserta = array_filter(
                $daftarPeserta,
                fn (array $item): bool => $item['divisi'] === $divisiDipilih
            );
        }

        $daftarDivisi = ['Web Development', 'UI/UX Design', 'AI Engineering', 'Mobile Development'];

        return view('peserta.index', compact('daftarPeserta', 'daftarDivisi', 'divisiDipilih'));
    }

    public function create(): View
    {
        $daftarDivisi = ['Web Development', 'UI/UX Design', 'AI Engineering', 'Mobile Development'];
        return view('peserta.create', compact('daftarDivisi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'   => ['required', 'min:3'],
            'divisi' => ['required'],
            'kampus' => ['required'],
        ], [
            'nama.required'   => 'Nama peserta wajib diisi.',
            'nama.min'        => 'Nama minimal 3 karakter.',
            'divisi.required' => 'Silakan pilih divisi.',
            'kampus.required' => 'Asal kampus wajib diisi.',
        ]);

        return redirect()
            ->route('latihan.peserta.index')
            ->with('sukses', "Simulasi tambah berhasil untuk {$validated['nama']} ({$validated['divisi']}). Penyimpanan ke database dibahas di Minggu 4.");
    }

    /**
     * Demo route parameter wajib: /latihan/peserta/{peserta}
     */
    public function show(string $id): View
    {
        $peserta = PesertaData::find((int) $id);

        if ($peserta === null) {
            abort(404); // Memicu halaman resources/views/errors/404.blade.php
        }

        return view('peserta.show', compact('peserta'));
    }

    public function edit(string $id): View
    {
        $peserta = PesertaData::find((int) $id);

        if ($peserta === null) {
            abort(404);
        }

        $daftarDivisi = ['Web Development', 'UI/UX Design', 'AI Engineering', 'Mobile Development'];
        return view('peserta.edit', compact('peserta', 'daftarDivisi'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $peserta = PesertaData::find((int) $id);
        if ($peserta === null) {
            abort(404);
        }

        $validated = $request->validate([
            'nama'   => ['required', 'min:3'],
            'divisi' => ['required'],
            'kampus' => ['required'],
        ]);

        return redirect()
            ->route('latihan.peserta.index')
            ->with('sukses', "Simulasi update berhasil untuk ID #{$id} ({$validated['nama']}).");
    }

    public function destroy(string $id): RedirectResponse
    {
        $peserta = PesertaData::find((int) $id);
        if ($peserta === null) {
            abort(404);
        }

        return redirect()
            ->route('latihan.peserta.index')
            ->with('sukses', "Simulasi hapus via DELETE + @csrf berhasil untuk {$peserta['nama']}.");
    }
}
