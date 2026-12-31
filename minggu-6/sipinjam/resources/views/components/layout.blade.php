@props(['title' => 'SIPINJAM'])
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title }} - SIPINJAM Udacoding</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/sipinjam.css') }}" />
</head>
<body>
  <x-navbar />

  <main>
    {{ $slot }}
  </main>

  <footer class="footer">
    <div class="wrap footer-grid">
      <p><strong>SIPINJAM</strong> &mdash; Sistem Peminjaman Inventaris Kantor Udacoding</p>
      <p>Magang Udacoding Batch 15 &middot; Minggu 6</p>
    </div>
  </footer>
</body>
</html>
