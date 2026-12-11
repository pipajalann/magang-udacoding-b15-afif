<x-layout title="Demo Form POST & CSRF">
  <div class="page-head">
    <h1>Demo Route POST &amp; Proteksi @@csrf</h1>
    <p>Route: <code>POST /latihan/kontak</code> — proteksi CSRF cukup 1 direktif <code>@@csrf</code> di Blade.</p>
  </div>

  <x-card title="Kirim Pesan Latihan" badge="POST + CSRF">
    <form method="POST" action="{{ route('latihan.kontak.kirim') }}" class="form-stack" novalidate>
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
        <label for="pesan">Pesan *</label>
        <textarea
          id="pesan"
          name="pesan"
          rows="4"
          placeholder="Tulis pesan singkat..."
          class="@error('pesan') input-error @enderror"
        >{{ old('pesan') }}</textarea>
        @error('pesan')
          <p class="field-error">{{ $message }}</p>
        @enderror
      </div>

      <button type="submit" class="btn btn-full">Kirim Pesan</button>
    </form>
  </x-card>
</x-layout>
