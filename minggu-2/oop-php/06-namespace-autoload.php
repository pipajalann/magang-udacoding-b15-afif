<?php
declare(strict_types=1);

/*
 * LATIHAN 6: Namespace + Autoload dengan Composer (PSR-4)
 *
 * - Namespace adalah "alamat/marga" class agar nama class tidak bentrok di proyek besar.
 * - Composer autoload (dipicu lewat "composer dump-autoload") membuat file vendor/autoload.php
 *   sehingga kita cukup menulis 1 baris require saja. Semua class di folder src/ akan dimuat
 *   otomatis saat dipanggil dengan "use App\...". Pola ini dipakai terus di Laravel!
 */

$autoloadPath = __DIR__ . '/vendor/autoload.php';
$autoloadSiap = file_exists($autoloadPath);
$ringkasan    = '';

if ($autoloadSiap) {
    require $autoloadPath;

    // Tidak perlu require file Peserta.php, PesertaWeb.php, atau LaporanService.php satu per satu!
    $peserta = new \App\Models\PesertaWeb('Afif Ananda Utama', 'OOP PHP, MySQL, dan Laravel');
    $service = new \App\Services\LaporanService();
    $ringkasan = $service->buatRingkasan($peserta);
}

$pageTitle = '6. Namespace & Composer Autoload';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <h1>6. Namespace &amp; Autoload dengan Composer</h1>
  <p>Memuat class <code>App\Models\PesertaWeb</code> dan <code>App\Services\LaporanService</code> secara otomatis lewat <code>vendor/autoload.php</code>.</p>
</div>

<section class="card">
  <h3>Output Autoload PSR-4</h3>
  <?php if ($autoloadSiap): ?>
    <p><strong>Status Autoload:</strong> <span class="status-lulus">Aktif (vendor/autoload.php ditemukan)</span></p>
    <p><strong>Hasil LaporanService:</strong> <?= htmlspecialchars($ringkasan, ENT_QUOTES, 'UTF-8') ?></p>
  <?php else: ?>
    <p><strong>Status Autoload:</strong> <span class="status-gagal">Belum dijalankan</span></p>
    <p>Jalankan perintah berikut di folder <code>minggu-2/oop-php</code>:</p>
    <pre class="code-box">composer dump-autoload</pre>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
