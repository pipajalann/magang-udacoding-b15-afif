@props(['title' => 'Latihan Laravel - Minggu 3'])
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
</head>
<body>
  {{-- Blade Component Navbar --}}
  <x-navbar />

  <main class="section">
    <div class="wrap stack">
      {{-- Demo include untuk menampilkan flash message --}}
      @include('partials.alert')

      {{-- Slot: isi unik tiap halaman masuk di sini --}}
      {{ $slot }}
    </div>
  </main>

  {{-- Blade Component Footer --}}
  <x-footer />
</body>
</html>
