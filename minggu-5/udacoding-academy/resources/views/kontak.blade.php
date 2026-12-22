<x-layout title="Kontak">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">Hubungi Kami</span>
      <h1>Kontak Udacoding Academy</h1>
      <p class="muted">Punya pertanyaan seputar kelas atau ingin mendaftar? Kirim pesan lewat formulir di bawah ini.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <div class="grid-2">
        <x-card class="form-card" badge="Formulir Pesan">
          <h3>Kirim Pesan ke Tim Kami</h3>

          <form method="POST" action="{{ route('kontak.kirim') }}" class="stack" novalidate>
            @csrf

            <div class="field">
              <label for="nama">Nama Lengkap *</label>
              <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Contoh: Afif Ananda Utama"
                class="@error('nama') input-error @enderror"
              />
              @error('nama')
                <p class="field-error">{{ $message }}</p>
              @enderror
            </div>

            <div class="field">
              <label for="email">Alamat Email *</label>
              <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                class="@error('email') input-error @enderror"
              />
              @error('email')
                <p class="field-error">{{ $message }}</p>
              @enderror
            </div>

            <div class="field">
              <label for="pesan">Pesan *</label>
              <textarea
                id="pesan"
                name="pesan"
                rows="4"
                placeholder="Tulis pertanyaan atau kelas yang kamu minati..."
                class="@error('pesan') input-error @enderror"
              >{{ old('pesan') }}</textarea>
              @error('pesan')
                <p class="field-error">{{ $message }}</p>
              @enderror
            </div>

            <button type="submit" class="btn btn-full">Kirim Pesan</button>
          </form>
        </x-card>

        <x-card badge="Informasi (Contoh)" badgeClass="badge badge-teal">
          <h3>Kantor &amp; Jam Layanan</h3>
          <p class="muted">Alamat dan kontak berikut adalah data contoh untuk studi kasus website profil akademi.</p>

          <ul class="silabus-list">
            <li>Lokasi: Batam Center, Kepulauan Riau</li>
            <li>Email: halo@udacoding-academy-contoh.id</li>
            <li>WhatsApp: +62 812-0000-0000</li>
            <li>Jam Layanan: Senin - Jumat, 09.00 - 17.00 WIB</li>
          </ul>
        </x-card>
      </div>
    </div>
  </section>
</x-layout>
