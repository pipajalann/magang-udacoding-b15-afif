<?php
declare(strict_types=1);

/*
 * LATIHAN 3: Inheritance (Pewarisan) & Method Overriding
 *
 * - Inheritance (extends) memungkinkan class anak mewarisi property dan method dari class induk
 *   sehingga kita tidak perlu menulis ulang kode yang sama.
 * - Method Overriding berarti class anak menulis ulang method milik induk agar perilakunya
 *   disesuaikan dengan tugas masing-masing divisi.
 */

// Class Induk (Parent)
class Peserta
{
    public function __construct(
        protected string $nama,
        protected string $divisi
    ) {}

    public function info(): string
    {
        return "{$this->nama} ({$this->divisi})";
    }

    // Method default yang nanti akan di-override oleh tiap class anak
    public function kerjakanTugas(): string
    {
        return 'Mengerjakan tugas magang umum.';
    }
}

// Class Anak 1: Web Development
class PesertaWeb extends Peserta
{
    public function __construct(string $nama)
    {
        parent::__construct($nama, 'Web Development');
    }

    public function kerjakanTugas(): string
    {
        return 'Membangun halaman web responsif, OOP PHP, dan aplikasi Laravel.';
    }
}

// Class Anak 2: UI/UX Design
class PesertaUIUX extends Peserta
{
    public function __construct(string $nama)
    {
        parent::__construct($nama, 'UI/UX Design');
    }

    public function kerjakanTugas(): string
    {
        return 'Merancang wireframe, prototype interaktif, dan design system di Figma.';
    }
}

// Class Anak 3: Artificial Intelligence
class PesertaAI extends Peserta
{
    public function __construct(string $nama)
    {
        parent::__construct($nama, 'AI Engineering');
    }

    public function kerjakanTugas(): string
    {
        return 'Mengolah dataset, melatih model machine learning, dan mengevaluasi akurasi.';
    }
}

$tim = [
    new PesertaWeb('Afif Ananda Utama'),
    new PesertaUIUX('Nadia Kusuma'),
    new PesertaAI('Raka Pratama'),
];

$pageTitle = '3. Inheritance & Method Overriding';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <h1>3. Inheritance &amp; Method Overriding</h1>
  <p>Class <code>PesertaWeb</code>, <code>PesertaUIUX</code>, dan <code>PesertaAI</code> mewarisi <code>Peserta</code> lalu menyesuaikan method <code>kerjakanTugas()</code>.</p>
</div>

<section class="card table-wrap">
  <table class="data-table">
    <thead>
      <tr>
        <th>Peserta (Method Warisan)</th>
        <th>Tugas Utama (Method Overriding)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($tim as $anggota): ?>
        <tr>
          <td><strong><?= htmlspecialchars($anggota->info(), ENT_QUOTES, 'UTF-8') ?></strong></td>
          <td><?= htmlspecialchars($anggota->kerjakanTugas(), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
