<x-layout title="Registrasi Staf">
  <section class="section">
    <div class="auth-wrap stack">
      @include('partials.flash')

      <div class="card form-card">
        <span class="badge badge-info">Daftar Akun Peminjam</span>
        <h1>Registrasi Staf Udacoding</h1>
        <p class="muted">Buat akun staf untuk mengajukan peminjaman barang inventaris kantor.</p>

        <form method="POST" action="{{ route('register.post') }}" class="stack">
          @csrf

          <div class="field">
            <label for="name">Nama Lengkap *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" minlength="3" required />
          </div>

          <div class="field">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required />
          </div>

          <div class="grid-2">
            <div class="field">
              <label for="department">Divisi / Departemen *</label>
              <input type="text" id="department" name="department" value="{{ old('department') }}" placeholder="Web Development" required />
            </div>
            <div class="field">
              <label for="phone">No. HP / WhatsApp</label>
              <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx" />
            </div>
          </div>

          <div class="grid-2">
            <div class="field">
              <label for="password">Password (min 8 karakter) *</label>
              <input type="password" id="password" name="password" minlength="8" required />
            </div>
            <div class="field">
              <label for="password_confirmation">Konfirmasi Password *</label>
              <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required />
            </div>
          </div>

          <button type="submit" class="btn btn-full">Daftar Sekarang</button>
        </form>

        <p class="muted small">
          Sudah punya akun? <a href="{{ route('login') }}" class="link-primary">Masuk di sini</a>
        </p>
      </div>
    </div>
  </section>
</x-layout>
