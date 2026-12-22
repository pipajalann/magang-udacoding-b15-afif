@if (session('sukses'))
  <div class="alert alert-sukses" role="alert">
    {{ session('sukses') }}
  </div>
@endif

@if (session('error'))
  <div class="alert alert-error" role="alert">
    {{ session('error') }}
  </div>
@endif

@if ($errors->any())
  <div class="alert alert-error" role="alert">
    Terdapat beberapa kolom yang belum valid. Silakan periksa pesan di bawah setiap input.
  </div>
@endif
