<?php
$pageTitle = 'Minggu 2 - OOP PHP Dasar';
require __DIR__ . '/includes/header.php';

$daftarMateri = [
    ['file' => '01-class-object.php',            'judul' => '1. Class, Object & Constructor',      'ket' => 'Membuat cetakan class, object, property, method, dan __construct.'],
    ['file' => '02-visibility-getter-setter.php','judul' => '2. Visibility, Getter & Setter',      'ket' => 'Membedakan public, protected, private, serta validasi lewat setter.'],
    ['file' => '03-inheritance-overriding.php',  'judul' => '3. Inheritance & Method Overriding',  'ket' => 'Pewarisan class Peserta ke PesertaWeb, PesertaUIUX, dan PesertaAI.'],
    ['file' => '04-static-konstanta.php',        'judul' => '4. Static & Konstanta Class',         'ket' => 'Property/method static milik bersama class dan konstanta const.'],
    ['file' => '05-abstract-interface.php',      'judul' => '5. Abstract Class & Interface',       'ket' => 'Template class abstrak dan kontrak wajib menggunakan interface.'],
    ['file' => '06-namespace-autoload.php',      'judul' => '6. Namespace & Composer Autoload',    'ket' => 'Mengatur namespace PSR-4 dan memuat class otomatis dengan Composer.'],
];
?>

<div class="page-head">
  <h1>Bagian A: OOP PHP Dasar</h1>
  <p>6 latihan dasar Object-Oriented Programming di PHP sebagai fondasi sebelum masuk Laravel di Minggu 3.</p>
</div>

<section>
  <div class="menu-grid">
    <?php foreach ($daftarMateri as $item): ?>
      <a href="<?= htmlspecialchars($item['file'], ENT_QUOTES, 'UTF-8') ?>" class="card">
        <h3><?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars($item['ket'], ENT_QUOTES, 'UTF-8') ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
