<x-layout title="Edit Profil & Password">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge">Role: {{ strtoupper($user->role) }}</span>
        <h1>Profil Saya</h1>
        <p class="muted">Perbarui informasi akun dan ganti password secara berkala.</p>
      </div>
      @if ($user->hasVerifiedEmail())
        <span class="badge badge-teal">Email Terverifikasi</span>
      @else
        <a href="{{ route('verification.notice') }}" class="btn btn-sm btn-soft">Verifikasi Email Sekarang</a>
      @endif
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <div class="grid-2">
        <x-card class="form-card" badge="Data Profil">
          <h3>Edit Nama &amp; Email</h3>

          <form method="POST" action="{{ route('profil.update') }}" class="stack">
            @csrf
            @method('PUT')

            <div class="field">
              <label for="name">Nama Lengkap *</label>
              <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="@error('name') input-error @enderror" />
              @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field">
              <label for="email">Email *</label>
              <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="@error('email') input-error @enderror" />
              @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-full">Simpan Profil</button>
          </form>
        </x-card>

        <x-card class="form-card" badge="Keamanan" badgeClass="badge badge-teal">
          <h3>Ganti Password</h3>

          <form method="POST" action="{{ route('profil.password') }}" class="stack">
            @csrf
            @method('PUT')

            <div class="field">
              <label for="current_password">Password Saat Ini *</label>
              <input type="password" id="current_password" name="current_password" required class="@error('current_password') input-error @enderror" />
              @error('current_password')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field">
              <label for="password">Password Baru (min 8 karakter) *</label>
              <input type="password" id="password" name="password" minlength="8" required class="@error('password') input-error @enderror" />
              @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field">
              <label for="password_confirmation">Konfirmasi Password Baru *</label>
              <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required />
            </div>

            <button type="submit" class="btn btn-full">Perbarui Password</button>
          </form>
        </x-card>
      </div>
    </div>
  </section>
</x-layout>
