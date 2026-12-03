<?php
declare(strict_types=1);

/**
 * Kumpulan fungsi bantu untuk escaping XSS, flash message, validasi, dan upload foto.
 */
class Helpers
{
    /**
     * Escape output HTML agar aman dari serangan XSS.
     */
    public static function e(?string $teks): string
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }

    public static function setFlash(string $tipe, string $pesan): void
    {
        Auth::mulaiSession();
        $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
    }

    public static function ambilFlash(): ?array
    {
        Auth::mulaiSession();
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    /**
     * Validasi form tambah/edit peserta.
     */
    public static function validasiPeserta(array $data, PesertaRepository $repo, ?int $ignoreId = null): array
    {
        $errors = [];

        if ($data['nama'] === '') {
            $errors['nama'] = 'Nama peserta wajib diisi.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Email wajib diisi.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif ($repo->emailSudahAda($data['email'], $ignoreId)) {
            $errors['email'] = 'Email sudah terdaftar, gunakan email lain.';
        }

        if ($data['no_hp'] === '') {
            $errors['no_hp'] = 'Nomor HP wajib diisi.';
        }

        if ($data['kampus'] === '') {
            $errors['kampus'] = 'Asal kampus/sekolah wajib diisi.';
        }

        if ($data['divisi_id'] <= 0) {
            $errors['divisi_id'] = 'Silakan pilih divisi.';
        }

        $statusValid = ['Aktif', 'Cuti', 'Selesai'];
        if (!in_array($data['status'], $statusValid, true)) {
            $errors['status'] = 'Status peserta tidak valid.';
        }

        return $errors;
    }

    /**
     * Upload foto peserta (JPG/PNG, maks 1 MB, nama file diacak).
     * Mengembalikan array ['nama' => ?string, 'error' => ?string].
     */
    public static function uploadFoto(array $file, string $folderUpload): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['nama' => null, 'error' => null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['nama' => null, 'error' => 'Gagal mengunggah foto.'];
        }

        // Batas ukuran maksimal 1 MB
        if ($file['size'] > 1024 * 1024) {
            return ['nama' => null, 'error' => 'Ukuran foto maksimal 1 MB.'];
        }

        // Cek MIME type asli file (bukan cuma dari ekstensi nama file)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        $ekstensiMap = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
        ];

        if (!isset($ekstensiMap[$mime])) {
            return ['nama' => null, 'error' => 'Format foto harus JPG atau PNG.'];
        }

        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0755, true);
        }

        $namaAcak = 'peserta_' . bin2hex(random_bytes(8)) . '.' . $ekstensiMap[$mime];
        $tujuan   = rtrim($folderUpload, '/\\') . DIRECTORY_SEPARATOR . $namaAcak;

        if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
            return ['nama' => null, 'error' => 'Tidak bisa menyimpan file foto ke server.'];
        }

        return ['nama' => $namaAcak, 'error' => null];
    }

    public static function hapusFoto(?string $namaFile, string $folderUpload): void
    {
        if ($namaFile === null || $namaFile === '') {
            return;
        }
        $path = rtrim($folderUpload, '/\\') . DIRECTORY_SEPARATOR . basename($namaFile);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
