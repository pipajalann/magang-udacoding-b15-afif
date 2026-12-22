<x-layout title="Register">
  <section class="section">
    <div class="wrap auth-wrap stack">
      @include('partials.flash')

      <x-card class="form-card" badge="Daftar Akun Baru">
        <h1>Registrasi Peserta</h1>
        <p class="muted">Buat akun baru untuk mulai mendaftar ke kelas di Udacoding Academy.</p>

        <form method="POST" action="{{ route('register.post') }}" class="stack">
          @csrf

          <div class="field">
            <label for="name">Nama Lengkap *</label>
            <input
              type="text"
              id="name"
              name="name"
              value="{{ old('name') }}"
              minlength="3"
              required
              class="@error('name') input-error @enderror"
            />
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="email">Email *</label>
            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email') }}"
              required
              class="@error('email') input-error @enderror"
            />
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="password">Password (minimal 8 karakter) *</label>
            <input
              type="password"
              id="password"
              name="password"
              minlength="8"
              required
              class="@error('password') input-error @enderror"
            />
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="password_confirmation">Konfirmasi Password *</label>
            <input
              type="password"
              id="password_confirmation"
              name="password_confirmation"
              minlength="8"
              required
            />
          </div>

          <button type="submit" class="btn btn-full">Daftar Sekarang</button>
        </form>

        <p class="muted">
          Sudah punya akun? <a href="{{ route('login') }}" class="link-primary">Login di sini</a>
        </p>
      </x-card>
    </div>
  </section>
</x-layout>
