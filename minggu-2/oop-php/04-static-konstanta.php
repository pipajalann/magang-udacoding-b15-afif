<?php
declare(strict_types=1);

/*
 * LATIHAN 4: Static Property/Method & Konstanta Class
 *
 * - Konstanta class (const) menyimpan nilai tetap yang tidak boleh diubah (contoh: nama program & batch).
 * - Static property & static method adalah milik bersama seluruh class, bukan milik 1 object tertentu.
 * - Cara memanggilnya memakai tanda titik dua ganda "::" (contoh: ProgramMagang::infoProgram()),
 *   tanpa harus membuat object baru dengan "new".
 */

class ProgramMagang
{
    // Konstanta class (nilai tetap)
    public const NAMA_PROGRAM = 'Magang Udacoding Batam';
    public const BATCH        = 15;

    // Static property: dipakai bersama untuk menghitung total peserta yang terdaftar
    private static int $totalPeserta = 0;

    public function __construct(public string $namaPeserta)
    {
        // Setiap kali object baru dibuat, hitungan bersama bertambah 1
        self::$totalPeserta++;
    }

    // Static method: bisa dipanggil langsung lewat nama class
    public static function getTotalPeserta(): int
    {
        return self::$totalPeserta;
    }

    public static function infoProgram(): string
    {
        return self::NAMA_PROGRAM . ' - Batch ' . self::BATCH;
    }
}

// Memanggil konstanta & static method sebelum membuat object apa pun
$infoAwal  = ProgramMagang::infoProgram();
$totalAwal = ProgramMagang::getTotalPeserta();

// Membuat 3 object peserta
$p1 = new ProgramMagang('Afif');
$p2 = new ProgramMagang('Syahid');
$p3 = new ProgramMagang('Nadia');

$totalAkhir = ProgramMagang::getTotalPeserta();

$pageTitle = '4. Static & Konstanta Class';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <h1>4. Static Property/Method &amp; Konstanta Class</h1>
  <p>Akses langsung memakai <code>ProgramMagang::...</code> tanpa perlu membuat object terlebih dahulu.</p>
</div>

<section class="card">
  <h3>Output Konstanta &amp; Static</h3>
  <p><strong>Konstanta (ProgramMagang::infoProgram()):</strong> <?= htmlspecialchars($infoAwal, ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Total peserta sebelum daftar:</strong> <?= $totalAwal ?></p>
  <p><strong>Peserta baru dibuat:</strong> <?= htmlspecialchars("{$p1->namaPeserta}, {$p2->namaPeserta}, {$p3->namaPeserta}", ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Total peserta sekarang (static):</strong> <strong><?= $totalAkhir ?> orang</strong></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
