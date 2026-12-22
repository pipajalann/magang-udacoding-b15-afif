<x-layout title="Atur Password Baru">
  <section class="section">
    <div class="wrap auth-wrap stack">
      @include('partials.flash')

      <x-card class="form-card" badge="Reset Password">
        <h1>Buat Password Baru</h1>

        <form method="POST" action="{{ route('password.update') }}" class="stack">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}" />

          <div class="field">
            <label for="email">Email *</label>
            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email', $email) }}"
              required
              class="@error('email') input-error @enderror"
            />
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="password">Password Baru (min 8 karakter) *</label>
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
            <label for="password_confirmation">Konfirmasi Password Baru *</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required />
          </div>

          <button type="submit" class="btn btn-full">Simpan Password Baru</button>
        </form>
      </x-card>
    </div>
  </section>
</x-layout>
