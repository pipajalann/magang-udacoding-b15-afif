<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Helpers.php';
require_once __DIR__ . '/src/PesertaRepository.php';

Auth::wajibLogin();

$pdo     = Database::koneksi();
$repo    = new PesertaRepository($pdo);
$id      = (int) ($_GET['id'] ?? 0);
$peserta = $repo->cariById($id);

if ($peserta === null) {
    Helpers::setFlash('error', 'Data peserta tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$statusClass = match ($peserta['status']) {
    'Aktif' => 'status-aktif',
    'Cuti'  => 'status-cuti',
    default => 'status-selesai',
};
$inisial = strtoupper(substr($peserta['nama'], 0, 1));

$pageTitle = 'Detail Peserta - ' . $peserta['nama'];
require __DIR__ . '/includes/header.php';
?>

<div class="row-between">
  <div class="page-head">
    <h1>Detail Peserta</h1>
    <p>Informasi lengkap peserta magang.</p>
  </div>
  <div class="filter-actions">
    <a href="index.php" class="btn btn-muted">Kembali</a>
    <a href="edit.php?id=<?= (int) $peserta['id'] ?>" class="btn">Edit</a>
    <form
      method="post"
      action="hapus.php"
      class="inline-form"
      onsubmit="return confirm('Yakin ingin menghapus peserta <?= Helpers::e($peserta['nama']) ?>?');"
    >
      <input type="hidden" name="csrf_token" value="<?= Helpers::e(Auth::csrfToken()) ?>" />
      <input type="hidden" name="id" value="<?= (int) $peserta['id'] ?>" />
      <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
  </div>
</div>

<section class="card">
  <div class="detail-grid">
    <div>
      <?php if (!empty($peserta['foto']) && is_file(__DIR__ . '/uploads/' . $peserta['foto'])): ?>
        <img
          src="uploads/<?= Helpers::e($peserta['foto']) ?>"
          alt="Foto <?= Helpers::e($peserta['nama']) ?>"
          class="detail-foto"
        />
      <?php else: ?>
        <div class="detail-foto-empty" aria-hidden="true"><?= Helpers::e($inisial) ?></div>
      <?php endif; ?>
    </div>

    <div class="detail-list">
      <div class="detail-item">
        <small>Nama Lengkap</small>
        <strong><?= Helpers::e($peserta['nama']) ?></strong>
      </div>
      <div class="detail-item">
        <small>Divisi</small>
        <strong><?= Helpers::e($peserta['nama_divisi']) ?></strong>
      </div>
      <div class="detail-item">
        <small>Email</small>
        <strong><?= Helpers::e($peserta['email']) ?></strong>
      </div>
      <div class="detail-item">
        <small>Nomor HP</small>
        <strong><?= Helpers::e($peserta['no_hp']) ?></strong>
      </div>
      <div class="detail-item">
        <small>Asal Kampus / Sekolah</small>
        <strong><?= Helpers::e($peserta['kampus']) ?></strong>
      </div>
      <div class="detail-item">
        <small>Status</small>
        <span class="status-badge <?= $statusClass ?>"><?= Helpers::e($peserta['status']) ?></span>
      </div>
      <div class="detail-item">
        <small>Terdaftar Pada</small>
        <strong><?= Helpers::e($peserta['created_at']) ?></strong>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
