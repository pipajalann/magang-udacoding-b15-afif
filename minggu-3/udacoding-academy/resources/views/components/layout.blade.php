@props(['title' => 'Udacoding Academy'])
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Udacoding Academy - Website profil akademi coding untuk belajar Web, Mobile, UI/UX, dan AI." />
  <title>{{ $title }} - Udacoding Academy</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="{{ asset('css/academy.css') }}" />
</head>
<body>
  <x-navbar />

  <main>
    {{ $slot }}
  </main>

  <x-footer />
</body>
</html>
