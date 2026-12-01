<?php
declare(strict_types=1);

/*
 * LATIHAN 2: Visibility (public, protected, private), Getter & Setter
 *
 * - public    : bisa diakses langsung dari mana saja (dalam maupun luar class).
 * - protected : hanya bisa diakses dari dalam class itu sendiri dan class turunannya (child).
 * - private   : hanya bisa diakses dari dalam class itu sendiri (paling ketat).
 * - Getter    : method untuk membaca property private secara aman.
 * - Setter    : method untuk mengubah property private sambil melakukan validasi terlebih dahulu.
 */

class NilaiPeserta
{
    public string $nama;            // boleh dibaca/diubah langsung dari luar
    protected string $divisi;       // hanya untuk class ini dan turunannya
    private float $nilai = 0.0;     // dijaga ketat, harus lewat getter & setter

    public function __construct(string $nama, string $divisi, float $nilaiAwal)
    {
        $this->nama   = $nama;
        $this->divisi = $divisi;
        $this->setNilai($nilaiAwal); // tetap lewat setter agar tervalidasi
    }

    // Getter untuk membaca property private $nilai
    public function getNilai(): float
    {
        return $this->nilai;
    }

    // Getter untuk membaca property protected $divisi
    public function getDivisi(): string
    {
        return $this->divisi;
    }

    // Setter dengan validasi: nilai hanya boleh 0 sampai 100
    public function setNilai(float $nilaiBaru): string
    {
        if ($nilaiBaru < 0 || $nilaiBaru > 100) {
            return "Ditolak! Nilai {$nilaiBaru} tidak valid (harus 0-100).";
        }

        $this->nilai = $nilaiBaru;
        return "Berhasil! Nilai {$this->nama} diubah menjadi {$this->nilai}.";
    }
}

$afif = new NilaiPeserta('Afif', 'Web Development', 85);

// Mencoba mengubah nilai lewat setter (satu valid, satu tidak valid)
$hasilValid     = $afif->setNilai(92.5);
$hasilTidakValid = $afif->setNilai(150);

$pageTitle = '2. Visibility, Getter & Setter';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <h1>2. Visibility (public, protected, private), Getter &amp; Setter</h1>
  <p>Property <code>private $nilai</code> tidak bisa diubah sembarangan dari luar, melainkan harus melewati validasi di <code>setNilai()</code>.</p>
</div>

<section class="card">
  <h3>Hasil Uji Getter &amp; Setter</h3>
  <p><strong>Nama (public):</strong> <?= htmlspecialchars($afif->nama, ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Divisi (protected via getter):</strong> <?= htmlspecialchars($afif->getDivisi(), ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Tes setNilai(92.5):</strong> <?= htmlspecialchars($hasilValid, ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Tes setNilai(150):</strong> <?= htmlspecialchars($hasilTidakValid, ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Nilai Akhir (via getNilai):</strong> <strong><?= $afif->getNilai() ?></strong></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
