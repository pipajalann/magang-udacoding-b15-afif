<x-layout :title="'Edit - ' . $peserta['nama']">
  <div class="row-between">
    <div class="page-head">
      <h1>Edit Peserta #{{ $peserta['id'] }}</h1>
      <p>Route: <code>PUT /latihan/peserta/{id}</code> memakai <code>@@method('PUT')</code> dan <code>@@csrf</code>.</p>
    </div>
    <a href="{{ route('latihan.peserta.index') }}" class="btn btn-muted">Kembali</a>
  </div>

  <x-card title="Form Edit Peserta" badge="PUT + CSRF">
    <form method="POST" action="{{ route('latihan.peserta.update', $peserta['id']) }}" class="form-stack" novalidate>
      @csrf
      @method('PUT')

      <div class="field">
        <label for="nama">Nama Peserta *</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $peserta['nama']) }}" class="@error('nama') input-error @enderror" />
        @error('nama')<p class="field-error">{{ $message }}</p>@enderror
      </div>

      <div class="field">
        <label for="divisi">Divisi *</label>
        <select id="divisi" name="divisi" class="@error('divisi') input-error @enderror">
          @foreach ($daftarDivisi as $div)
            <option value="{{ $div }}" {{ old('divisi', $peserta['divisi']) === $div ? 'selected' : '' }}>{{ $div }}</option>
          @endforeach
        </select>
        @error('divisi')<p class="field-error">{{ $message }}</p>@enderror
      </div>

      <div class="field">
        <label for="kampus">Asal Kampus *</label>
        <input type="text" id="kampus" name="kampus" value="{{ old('kampus', $peserta['kampus']) }}" class="@error('kampus') input-error @enderror" />
        @error('kampus')<p class="field-error">{{ $message }}</p>@enderror
      </div>

      <button type="submit" class="btn btn-full">Simpan Perubahan</button>
    </form>
  </x-card>
</x-layout>
