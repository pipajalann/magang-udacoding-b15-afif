<?php
$pageTitle = $pageTitle ?? 'Data Peserta Magang';
$flash     = Helpers::ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= Helpers::e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="../../minggu-1/landing-page/css/style.css" />
  <link rel="stylesheet" href="../../minggu-1/php-dasar/css/php-extra.css" />
  <link rel="stylesheet" href="css/crud.css" />
</head>
<body>
  <header class="navbar">
    <div class="wrap nav-bar">
      <a href="index.php" class="logo">Data Peserta Magang</a>
      <?php if (Auth::sudahLogin()): ?>
        <nav class="nav-menu nav-always" aria-label="Navigasi CRUD Peserta">
          <span class="admin-pill">Admin: <?= Helpers::e(Auth::username()) ?></span>
          <a href="index.php" class="btn">Daftar Peserta</a>
          <a href="tambah.php" class="btn">+ Tambah</a>
          <form method="post" action="logout.php" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= Helpers::e(Auth::csrfToken()) ?>" />
            <button type="submit" class="btn btn-danger">Logout</button>
          </form>
        </nav>
      <?php endif; ?>
    </div>
  </header>

  <main class="section">
    <div class="wrap php-wrap">
      <?php if ($flash !== null): ?>
        <div class="alert <?= $flash['tipe'] === 'sukses' ? 'alert-sukses' : 'alert-error' ?>" role="alert">
          <?= Helpers::e($flash['pesan']) ?>
        </div>
      <?php endif; ?>
