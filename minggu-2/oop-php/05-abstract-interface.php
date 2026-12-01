<?php
declare(strict_types=1);

/*
 * LATIHAN 5: Abstract Class & Interface
 *
 * - Abstract class adalah cetakan "setengah jadi". Tidak bisa di-new secara langsung,
 *   tapi boleh punya method jadi + method abstract (kosong) yang WAJIB diisi oleh class turunannya.
 * - Interface adalah kontrak murni (hanya daftar nama method tanpa isi).
 *   Class yang memakai "implements" wajib membuat semua method yang tertulis di interface tersebut.
 */

// Interface: kontrak wajib untuk peserta yang ikut Demo Day
interface BisaPresentasi
{
    public function presentasiDemo(): string;
}

// Abstract Class: kerangka dasar semua peserta magang
abstract class PesertaMagang
{
    public function __construct(protected string $nama) {}

    // Method biasa (sudah ada isinya, langsung diwarisi anak)
    public function getNama(): string
    {
        return $this->nama;
    }

    // Method abstract (wajib dibuat isinya oleh setiap class anak)
    abstract public function proyekUtama(): string;
}

// Class nyata: mewarisi abstract class DAN mengikuti kontrak interface
class PesertaFullstack extends PesertaMagang implements BisaPresentasi
{
    public function proyekUtama(): string
    {
        return 'Aplikasi Web Fullstack (HTML, CSS, PHP, MySQL, Laravel)';
    }

    public function presentasiDemo(): string
    {
        return "{$this->nama} mempresentasikan live demo proyek selama 5 menit.";
    }
}

$afif = new PesertaFullstack('Afif Ananda Utama');

$pageTitle = '5. Abstract Class & Interface';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <h1>5. Abstract Class &amp; Interface</h1>
  <p><code>PesertaFullstack</code> mewarisi <code>abstract class PesertaMagang</code> sekaligus memenuhi kontrak <code>interface BisaPresentasi</code>.</p>
</div>

<section class="card">
  <h3>Output Implementasi</h3>
  <p><strong>Nama (method warisan abstract class):</strong> <?= htmlspecialchars($afif->getNama(), ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Proyek Utama (wajib dari abstract method):</strong> <?= htmlspecialchars($afif->proyekUtama(), ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Demo Mingguan (wajib dari interface):</strong> <?= htmlspecialchars($afif->presentasiDemo(), ENT_QUOTES, 'UTF-8') ?></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
