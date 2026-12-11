@if (session('sukses'))
  <div class="alert alert-sukses" role="alert">
    {{ session('sukses') }}
  </div>
@endif

@if ($errors->any())
  <div class="alert alert-error" role="alert">
    Periksa kembali input yang masih belum valid di bawah ini.
  </div>
@endif
