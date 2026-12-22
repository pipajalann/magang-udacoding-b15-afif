<x-layout title="Verifikasi Email">
  <section class="section">
    <div class="wrap auth-wrap stack">
      @include('partials.flash')

      <x-card class="form-card" badge="Verifikasi Email">
        <h1>Verifikasi Alamat Email Kamu</h1>
        <p class="muted">
          Link verifikasi email telah dikirim ke <strong>{{ auth()->user()->email }}</strong>.
          Jika memakai mode lokal (<code>MAIL_MAILER=log</code>), kamu bisa membuka link verifikasinya di file
          <code>storage/logs/laravel.log</code>.
        </p>

        <form method="POST" action="{{ route('verification.send') }}">
          @csrf
          <button type="submit" class="btn btn-full">Kirim Ulang Link Verifikasi</button>
        </form>

        <a href="{{ route('profil.edit') }}" class="btn btn-soft btn-full">Lanjut ke Halaman Profil</a>
      </x-card>
    </div>
  </section>
</x-layout>
