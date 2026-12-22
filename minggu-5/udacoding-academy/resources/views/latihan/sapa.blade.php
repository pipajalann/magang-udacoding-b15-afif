<x-layout title="Demo Route Parameter Opsional">
  <div class="page-head">
    <h1>Demo Route Parameter Opsional</h1>
    <p>Route: <code>GET /latihan/sapa/{nama?}</code> — data dikirim dari <code>LatihanController::sapa()</code> memakai <code>-&gt;with()</code>.</p>
  </div>

  <x-card title="Hasil Sapaan" :badge="$pakaiDefault ? 'Nilai Default' : 'Dari URL'">
    <h2>Halo, {{ $nama }}!</h2>

    @if ($pakaiDefault)
      <p class="muted">Kamu tidak mengisi parameter <code>{nama?}</code> di URL, jadi Laravel otomatis menampilkan nilai default <strong>Tamu</strong>.</p>
    @else
      <p class="muted">Nilai <strong>{{ $nama }}</strong> diambil langsung dari segmen URL parameter <code>{nama?}</code>.</p>
    @endif

    <div class="actions">
      <a href="{{ route('latihan.sapa') }}" class="btn btn-muted">Tanpa Nama (/latihan/sapa)</a>
      <a href="{{ route('latihan.sapa', ['nama' => 'Afif']) }}" class="btn">Dengan Nama (/latihan/sapa/Afif)</a>
      <a href="{{ route('latihan.sapa', ['nama' => 'Udacoding']) }}" class="btn">Dengan Nama (/latihan/sapa/Udacoding)</a>
    </div>
  </x-card>
</x-layout>
