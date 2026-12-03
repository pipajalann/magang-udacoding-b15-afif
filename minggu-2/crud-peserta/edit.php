<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Helpers.php';
require_once __DIR__ . '/src/PesertaRepository.php';

Auth::wajibLogin();

$pdo          = Database::koneksi();
$repo         = new PesertaRepository($pdo);
$daftarDivisi = $repo->ambilSemuaDivisi();

$id      = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$peserta = $repo->cariById($id);

if ($peserta === null) {
    Helpers::setFlash('error', 'Data peserta tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$data = [
    'nama'      => $peserta['nama'],
    'email'     => $peserta['email'],
    'no_hp'     => $peserta['no_hp'],
    'kampus'    => $peserta['kampus'],
    'divisi_id' => (int) $peserta['divisi_id'],
    'status'    => $peserta['status'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::cekCsrf($_POST['csrf_token'] ?? null)) {
        Helpers::setFlash('error', 'Token CSRF tidak valid. Silakan coba lagi.');
        header('Location: edit.php?id=' . $id);
        exit;
    }

    $data = [
        'nama'      => trim((string) ($_POST['nama'] ?? '')),
        'email'     => trim((string) ($_POST['email'] ?? '')),
        'no_hp'     => trim((string) ($_POST['no_hp'] ?? '')),
        'kampus'    => trim((string) ($_POST['kampus'] ?? '')),
        'divisi_id' => (int) ($_POST['divisi_id'] ?? 0),
        'status'    => trim((string) ($_POST['status'] ?? 'Aktif')),
    ];

    $errors   = Helpers::validasiPeserta($data, $repo, $id);
    $namaFoto = $peserta['foto'];

    if (empty($errors)) {
        $upload = Helpers::uploadFoto($_FILES['foto'] ?? [], __DIR__ . '/uploads');
        if ($upload['error'] !== null) {
            $errors['foto'] = $upload['error'];
        } elseif ($upload['nama'] !== null) {
            // Hapus foto lama jika berhasil upload foto baru
            Helpers::hapusFoto($peserta['foto'], __DIR__ . '/uploads');
            $namaFoto = $upload['nama'];
        }
    }

    if (empty($errors)) {
        $data['foto'] = $namaFoto;
        $repo->ubah($id, $data);
        Helpers::setFlash('sukses', 'Data peserta "' . $data['nama'] . '" berhasil diperbarui.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Edit Peserta - ' . $peserta['nama'];
require __DIR__ . '/includes/header.php';
?>

<div class="row-between">
  <div class="page-head">
    <h1>Edit Data Peserta</h1>
    <p>Perbarui data peserta. Kosongkan upload foto jika tidak ingin mengganti foto lama.</p>
  </div>
  <a href="index.php" class="btn btn-muted">Kembali</a>
</div>

<section class="card form-card">
  <form method="post" action="edit.php?id=<?= $id ?>" enctype="multipart/form-data" class="form-kontak form-modern" novalidate>
    <input type="hidden" name="csrf_token" value="<?= Helpers::e(Auth::csrfToken()) ?>" />
    <input type="hidden" name="id" value="<?= $id ?>" />

    <div class="field">
      <label for="nama">Nama Lengkap *</label>
      <input type="text" id="nama" name="nama" value="<?= Helpers::e($data['nama']) ?>" class="<?= isset($errors['nama']) ? 'input-error' : '' ?>" />
      <?php if (isset($errors['nama'])): ?><p class="field-error"><?= Helpers::e($errors['nama']) ?></p><?php endif; ?>
    </div>

    <div class="form-row-2">
      <div class="field">
        <label for="email">Email (Unik) *</label>
        <input type="email" id="email" name="email" value="<?= Helpers::e($data['email']) ?>" class="<?= isset($errors['email']) ? 'input-error' : '' ?>" />
        <?php if (isset($errors['email'])): ?><p class="field-error"><?= Helpers::e($errors['email']) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="no_hp">Nomor HP *</label>
        <input type="tel" id="no_hp" name="no_hp" value="<?= Helpers::e($data['no_hp']) ?>" class="<?= isset($errors['no_hp']) ? 'input-error' : '' ?>" />
        <?php if (isset($errors['no_hp'])): ?><p class="field-error"><?= Helpers::e($errors['no_hp']) ?></p><?php endif; ?>
      </div>
    </div>

    <div class="field">
      <label for="kampus">Asal Kampus / Sekolah *</label>
      <input type="text" id="kampus" name="kampus" value="<?= Helpers::e($data['kampus']) ?>" class="<?= isset($errors['kampus']) ? 'input-error' : '' ?>" />
      <?php if (isset($errors['kampus'])): ?><p class="field-error"><?= Helpers::e($errors['kampus']) ?></p><?php endif; ?>
    </div>

    <div class="form-row-2">
      <div class="field">
        <label for="divisi_id">Divisi *</label>
        <select id="divisi_id" name="divisi_id" class="<?= isset($errors['divisi_id']) ? 'input-error' : '' ?>">
          <option value="0">-- Pilih divisi --</option>
          <?php foreach ($daftarDivisi as $div): ?>
            <option value="<?= (int) $div['id'] ?>" <?= $data['divisi_id'] === (int) $div['id'] ? 'selected' : '' ?>>
              <?= Helpers::e($div['nama_divisi']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['divisi_id'])): ?><p class="field-error"><?= Helpers::e($errors['divisi_id']) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status" class="<?= isset($errors['status']) ? 'input-error' : '' ?>">
          <?php foreach (['Aktif', 'Cuti', 'Selesai'] as $st): ?>
            <option value="<?= $st ?>" <?= $data['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['status'])): ?><p class="field-error"><?= Helpers::e($errors['status']) ?></p><?php endif; ?>
      </div>
    </div>

    <div class="field">
      <label for="foto">Ganti Foto (Opsional - JPG/PNG, maks 1 MB)</label>
      <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" class="<?= isset($errors['foto']) ? 'input-error' : '' ?>" />
      <?php if (isset($errors['foto'])): ?><p class="field-error"><?= Helpers::e($errors['foto']) ?></p><?php endif; ?>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn">Simpan Perubahan</button>
    </div>
  </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
