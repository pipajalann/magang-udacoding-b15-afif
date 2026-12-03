<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Helpers.php';
require_once __DIR__ . '/src/PesertaRepository.php';

// Proteksi: wajib login admin
Auth::wajibLogin();

$pdo  = Database::koneksi();
$repo = new PesertaRepository($pdo);

// Parameter pencarian, filter divisi, dan pagination (5 data per halaman)
$cari       = trim((string) ($_GET['cari'] ?? ''));
$divisiId   = (int) ($_GET['divisi'] ?? 0);
$perHalaman = 5;

$totalData    = $repo->hitungTotal($cari, $divisiId);
$totalHalaman = max(1, (int) ceil($totalData / $perHalaman));
$halaman      = max(1, min((int) ($_GET['page'] ?? 1), $totalHalaman));

$daftarDivisi  = $repo->ambilSemuaDivisi();
$daftarPeserta = $repo->ambilDaftar($cari, $divisiId, $halaman, $perHalaman);

$pageTitle = 'Daftar Peserta Magang';
require __DIR__ . '/includes/header.php';
?>

<div class="row-between">
  <div class="page-head">
    <h1>Data Peserta Magang</h1>
    <p>Total <?= $totalData ?> peserta ditemukan (menampilkan <?= $perHalaman ?> data per halaman).</p>
  </div>
  <a href="tambah.php" class="btn">+ Tambah Peserta</a>
</div>

<!-- Form Pencarian & Filter Divisi -->
<section class="card">
  <form method="get" action="index.php" class="form-kontak form-modern filter-bar">
    <div class="field">
      <label for="cari">Cari Nama atau Kampus</label>
      <input
        type="text"
        id="cari"
        name="cari"
        value="<?= Helpers::e($cari) ?>"
        placeholder="Ketik nama peserta atau asal kampus..."
      />
    </div>

    <div class="field">
      <label for="divisi">Filter Divisi</label>
      <select id="divisi" name="divisi">
        <option value="0">Semua Divisi</option>
        <?php foreach ($daftarDivisi as $div): ?>
          <option value="<?= (int) $div['id'] ?>" <?= $divisiId === (int) $div['id'] ? 'selected' : '' ?>>
            <?= Helpers::e($div['nama_divisi']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="filter-actions">
      <button type="submit" class="btn">Terapkan</button>
      <?php if ($cari !== '' || $divisiId > 0): ?>
        <a href="index.php" class="btn btn-muted">Reset</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<!-- Tabel Daftar Peserta -->
<section class="card table-wrap">
  <?php if (empty($daftarPeserta)): ?>
    <p>Belum ada data peserta yang cocok dengan pencarian/filter.</p>
  <?php else: ?>
    <table class="data-table table-center">
      <thead>
        <tr>
          <th>Foto</th>
          <th>Nama</th>
          <th>Divisi</th>
          <th>Kampus</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($daftarPeserta as $p): ?>
          <?php
            $statusClass = match ($p['status']) {
                'Aktif'   => 'status-aktif',
                'Cuti'    => 'status-cuti',
                default   => 'status-selesai',
            };
            $inisial = strtoupper(substr($p['nama'], 0, 1));
          ?>
          <tr>
            <td>
              <?php if (!empty($p['foto']) && is_file(__DIR__ . '/uploads/' . $p['foto'])): ?>
                <img
                  src="uploads/<?= Helpers::e($p['foto']) ?>"
                  alt="Foto <?= Helpers::e($p['nama']) ?>"
                  class="avatar-thumb"
                />
              <?php else: ?>
                <span class="avatar-placeholder" aria-hidden="true"><?= Helpers::e($inisial) ?></span>
              <?php endif; ?>
            </td>
            <td><strong><?= Helpers::e($p['nama']) ?></strong></td>
            <td><?= Helpers::e($p['nama_divisi']) ?></td>
            <td><?= Helpers::e($p['kampus']) ?></td>
            <td><span class="status-badge <?= $statusClass ?>"><?= Helpers::e($p['status']) ?></span></td>
            <td>
              <div class="aksi-group">
                <a href="detail.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-muted">Detail</a>
                <a href="edit.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm">Edit</a>
                <form
                  method="post"
                  action="hapus.php"
                  class="inline-form"
                  onsubmit="return confirm('Yakin ingin menghapus peserta <?= Helpers::e($p['nama']) ?>?');"
                >
                  <input type="hidden" name="csrf_token" value="<?= Helpers::e(Auth::csrfToken()) ?>" />
                  <input type="hidden" name="id" value="<?= (int) $p['id'] ?>" />
                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>

<!-- Pagination -->
<?php if ($totalHalaman > 1): ?>
  <nav class="pagination" aria-label="Navigasi Halaman">
    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
      <?php
        $query = http_build_query([
            'cari'   => $cari,
            'divisi' => $divisiId,
            'page'   => $i,
        ]);
      ?>
      <a href="index.php?<?= Helpers::e($query) ?>" class="page-link <?= $i === $halaman ? 'active' : '' ?>">
        <?= $i ?>
      </a>
    <?php endfor; ?>
  </nav>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
