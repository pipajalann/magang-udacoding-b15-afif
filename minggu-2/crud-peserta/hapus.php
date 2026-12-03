<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Helpers.php';
require_once __DIR__ . '/src/PesertaRepository.php';

Auth::wajibLogin();

// Hapus wajib menggunakan POST + verifikasi CSRF token (bukan link GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Helpers::setFlash('error', 'Metode tidak diizinkan untuk menghapus data.');
    header('Location: index.php');
    exit;
}

if (!Auth::cekCsrf($_POST['csrf_token'] ?? null)) {
    Helpers::setFlash('error', 'Token keamanan (CSRF) tidak valid.');
    header('Location: index.php');
    exit;
}

$id   = (int) ($_POST['id'] ?? 0);
$pdo  = Database::koneksi();
$repo = new PesertaRepository($pdo);

$peserta = $repo->cariById($id);
if ($peserta !== null) {
    Helpers::hapusFoto($peserta['foto'], __DIR__ . '/uploads');
    $repo->hapus($id);
    Helpers::setFlash('sukses', 'Peserta "' . $peserta['nama'] . '" berhasil dihapus.');
} else {
    Helpers::setFlash('error', 'Data peserta tidak ditemukan.');
}

header('Location: index.php');
exit;
