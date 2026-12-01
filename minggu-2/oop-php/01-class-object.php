<?php
declare(strict_types=1);

/*
 * LATIHAN 1: Class, Object, Property, Method, dan Constructor
 *
 * - Class ibarat cetakan/blueprint untuk membuat data yang terstruktur.
 * - Object adalah hasil cetakan nyata dari class (dibuat dengan kata kunci "new").
 * - Property adalah variabel/data yang dimiliki oleh object (contoh: $nama, $divisi).
 * - Method adalah fungsi/aksi yang bisa dilakukan oleh object (contoh: perkenalan()).
 * - Constructor (__construct) adalah method khusus yang otomatis jalan saat object baru dibuat.
 */

class Peserta
{
    // Property (data milik object)
    public string $nama;
    public string $divisi;
    public string $kota;

    // Constructor: otomatis mengisi property saat "new Peserta(...)" dipanggil
    public function __construct(string $nama, string $divisi, string $kota)
    {
        $this->nama   = $nama;
        $this->divisi = $divisi;
        $this->kota   = $kota;
    }

    // Method: aksi yang bisa dilakukan object Peserta
    public function perkenalan(): string
    {
        return "Halo, saya {$this->nama} dari divisi {$this->divisi} (asal {$this->kota}).";
    }
}

// Membuat 2 object berbeda dari 1 cetakan class Peserta
$peserta1 = new Peserta('Afif Ananda Utama', 'Web Development', 'Batam');
$peserta2 = new Peserta('Syahid Al Zikri', 'Web Development', 'Padang');

$pageTitle = '1. Class, Object & Constructor';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <h1>1. Class, Object, Property, Method &amp; Constructor</h1>
  <p>Satu cetakan <code>class Peserta</code> digunakan untuk mencetak beberapa object berbeda.</p>
</div>

<section class="card">
  <h3>Output Object</h3>
  <p><strong>Object 1:</strong> <?= htmlspecialchars($peserta1->perkenalan(), ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Object 2:</strong> <?= htmlspecialchars($peserta2->perkenalan(), ENT_QUOTES, 'UTF-8') ?></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
