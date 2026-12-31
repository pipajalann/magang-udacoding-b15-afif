<x-layout title="Login">
  <section class="section">
    <div class="auth-wrap stack">
      @include('partials.flash')

      <div class="card form-card">
        <span class="badge badge-info">SIPINJAM &middot; Inventaris Kantor</span>
        <h1>Masuk ke Akun</h1>
        <p class="muted">Login sebagai Admin Inventaris atau Staf Peminjam untuk mengelola peminjaman barang Udacoding.</p>

        <form method="POST" action="{{ route('login.post') }}" class="stack">
          @csrf

          <div class="field">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@udacoding.test" required autofocus class="@error('email') input-error @enderror" />
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required class="@error('password') input-error @enderror" />
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="row-between">
            <label class="check-item">
              <input type="checkbox" name="remember" value="1" />
              <span>Ingat saya</span>
            </label>
          </div>

          <button type="submit" class="btn btn-full">Masuk</button>
        </form>

        <p class="muted small">
          Belum punya akun staf? <a href="{{ route('register') }}" class="link-primary">Daftar sebagai Peminjam</a>
        </p>

        <ul class="info-list">
          <li>Admin: admin@udacoding.test / password123</li>
          <li>Peminjam (Rani): staf@udacoding.test / password123</li>
          <li>Peminjam (Budi): budi@udacoding.test / password123</li>
        </ul>
      </div>
    </div>
  </section>
</x-layout>
