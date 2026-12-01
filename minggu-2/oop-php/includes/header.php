<?php
$pageTitle = $pageTitle ?? 'OOP PHP Dasar - Minggu 2';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="../../minggu-1/landing-page/css/style.css" />
  <link rel="stylesheet" href="../../minggu-1/php-dasar/css/php-extra.css" />
</head>
<body>
  <header class="navbar">
    <div class="wrap nav-bar">
      <a href="index.php" class="logo">OOP PHP Dasar - Minggu 2</a>
      <nav class="nav-menu nav-always" aria-label="Navigasi OOP PHP">
        <a href="index.php" class="btn">Daftar Materi</a>
        <a href="../../minggu-1/php-dasar/index.php" class="btn">Minggu 1</a>
      </nav>
    </div>
  </header>

  <main class="section">
    <div class="wrap php-wrap">
