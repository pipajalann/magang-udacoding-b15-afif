@if (session('sukses'))
  <div class="alert alert-sukses">{{ session('sukses') }}</div>
@endif

@if (session('error'))
  <div class="alert alert-error">{{ session('error') }}</div>
@endif

@if (session('info'))
  <div class="alert alert-info">{{ session('info') }}</div>
@endif

@if ($errors->any())
  <div class="alert alert-error">
    <strong>Periksa kembali input Anda:</strong>
    <ul style="margin-top: 0.35rem; list-style: disc; padding-left: 1.25rem;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
