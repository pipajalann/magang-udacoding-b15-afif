<x-layout title="Lupa Password">
  <section class="section">
    <div class="wrap auth-wrap stack">
      @include('partials.flash')

      <x-card class="form-card" badge="Reset Password">
        <h1>Lupa Password?</h1>
        <p class="muted">
          Masukkan email akunmu. Laravel akan mengirim link reset password ke Mailtrap atau ke
          <code>storage/logs/laravel.log</code> (saat <code>MAIL_MAILER=log</code>).
        </p>

        <form method="POST" action="{{ route('password.email') }}" class="stack">
          @csrf

          <div class="field">
            <label for="email">Email Akun *</label>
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

          <button type="submit" class="btn btn-full">Kirim Link Reset Password</button>
        </form>

        <a href="{{ route('login') }}" class="link-primary">Kembali ke Halaman Login</a>
      </x-card>
    </div>
  </section>
</x-layout>
