<x-layout title="Login">
  <section class="section">
    <div class="wrap auth-wrap stack">
      @include('partials.flash')

      <x-card class="form-card" badge="Autentikasi">
        <h1>Masuk ke Akun</h1>
        <p class="muted">Login untuk mengakses Dashboard Admin, Panel Mentor, atau Kelas Saya.</p>

        <form method="POST" action="{{ route('login.post') }}" class="stack">
          @csrf

          <div class="field">
            <label for="email">Email *</label>
            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email') }}"
              placeholder="admin@udacoding.test"
              autocomplete="email"
              required
              class="@error('email') input-error @enderror"
            />
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="password">Password *</label>
            <input
              type="password"
              id="password"
              name="password"
              placeholder="Masukkan password"
              autocomplete="current-password"
              required
              class="@error('password') input-error @enderror"
            />
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="row-between">
            <label class="check-item">
              <input type="checkbox" name="remember" value="1" />
              <span>Ingat saya</span>
            </label>
            <a href="{{ route('password.request') }}" class="link-primary">Lupa password?</a>
          </div>

          <button type="submit" class="btn btn-full">Masuk</button>
        </form>

        <p class="muted">
          Belum punya akun? <a href="{{ route('register') }}" class="link-primary">Daftar sebagai Peserta</a>
        </p>

        <ul class="info-list">
          <li>Admin: admin@udacoding.test / password123</li>
          <li>Mentor: mentor@udacoding.test / password123</li>
          <li>Peserta: peserta@udacoding.test / password123</li>
        </ul>
      </x-card>
    </div>
  </section>
</x-layout>
