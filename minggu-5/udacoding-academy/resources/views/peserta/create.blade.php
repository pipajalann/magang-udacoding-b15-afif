<x-layout title="Tambah Peserta">
  <div class="row-between">
    <div class="page-head">
      <h1>Tambah Peserta (Simulasi Resource Store)</h1>
      <p>Route: <code>POST /latihan/peserta</code> menuju <code>PesertaController::store()</code>.</p>
    </div>
    <a href="{{ route('latihan.peserta.index') }}" class="btn btn-muted">Kembali</a>
  </div>

  <x-card title="Form Tambah Peserta" badge="POST + CSRF">
    <form method="POST" action="{{ route('latihan.peserta.store') }}" class="form-stack" novalidate>
      @csrf

      <div class="field">
        <label for="nama">Nama Peserta *</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="@error('nama') input-error @enderror" />
        @error('nama')<p class="field-error">{{ $message }}</p>@enderror
      </div>

      <div class="field">
        <label for="divisi">Divisi *</label>
        <select id="divisi" name="divisi" class="@error('divisi') input-error @enderror">
          <option value="">-- Pilih divisi --</option>
          @foreach ($daftarDivisi as $div)
            <option value="{{ $div }}" {{ old('divisi') === $div ? 'selected' : '' }}>{{ $div }}</option>
          @endforeach
        </select>
        @error('divisi')<p class="field-error">{{ $message }}</p>@enderror
      </div>

      <div class="field">
        <label for="kampus">Asal Kampus *</label>
        <input type="text" id="kampus" name="kampus" value="{{ old('kampus') }}" class="@error('kampus') input-error @enderror" />
        @error('kampus')<p class="field-error">{{ $message }}</p>@enderror
      </div>

      <button type="submit" class="btn btn-full">Simpan Peserta</button>
    </form>
  </x-card>
</x-layout>
