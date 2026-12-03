<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Helpers.php';

Auth::mulaiSession();

// Jika sudah login, langsung arahkan ke daftar peserta
if (Auth::sudahLogin()) {
    header('Location: index.php');
    exit;
}

$username = '';
$error    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $csrf     = $_POST['csrf_token'] ?? null;

    if (!Auth::cekCsrf($csrf)) {
        $error = 'Token keamanan (CSRF) tidak valid. Silakan muat ulang halaman.';
    } elseif ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        try {
            $pdo = Database::koneksi();
            if (Auth::login($pdo, $username, $password)) {
                Helpers::setFlash('sukses', 'Selamat datang, ' . $username . '!');
                header('Location: index.php');
                exit;
            }
            $error = 'Username atau password salah.';
        } catch (PDOException $e) {
            $error = 'Koneksi database gagal. Pastikan MySQL Laragon menyala dan db_magang.sql sudah di-import.';
        }
    }
}

$pageTitle = 'Login Admin - Data Peserta Magang';
require __DIR__ . '/includes/header.php';
?>

<section class="login-wrap">
  <div class="card form-card">
    <div class="form-card-head">
      <h1>Login Admin</h1>
      <p>Masuk untuk mengelola data peserta magang.</p>
    </div>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error" role="alert"><?= Helpers::e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" class="form-kontak form-modern" novalidate>
      <input type="hidden" name="csrf_token" value="<?= Helpers::e(Auth::csrfToken()) ?>" />

      <div class="field">
        <label for="username">Username</label>
        <input
          type="text"
          id="username"
          name="username"
          value="<?= Helpers::e($username) ?>"
          placeholder="admin"
          autocomplete="username"
          required
        />
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Masukkan password"
          autocomplete="current-password"
          required
        />
      </div>

      <div class="form-actions">
        <button type="submit" class="btn">Masuk</button>
      </div>
    </form>

    <p style="font-size: 0.85rem; color: var(--muted);">
      Akun default contoh: <strong>admin</strong> / <strong>admin123</strong>
    </p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
