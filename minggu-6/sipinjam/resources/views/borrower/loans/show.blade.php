<x-layout title="Detail Peminjaman Saya">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge {{ $loan->status_badge_class }}">
          {{ $loan->display_status }}
          @if ($loan->is_overdue) (+{{ $loan->late_days }} hari) @endif
        </span>
        <h1>{{ $loan->loan_code }}</h1>
      </div>
      <a href="{{ route('borrower.loans.index') }}" class="btn btn-soft">&larr; Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      @if ($loan->is_overdue)
        <div class="alert alert-error">
          Peminjaman Anda sudah <strong>terlambat {{ $loan->late_days }} hari</strong>. Mohon segera kembalikan barang ke Admin Inventaris.
        </div>
      @endif

      <div class="card">
        <h2>Ringkasan Pengajuan</h2>
        <p><strong>Tanggal Pinjam:</strong> {{ $loan->loan_date->format('d M Y') }}</p>
        <p><strong>Rencana Kembali:</strong> {{ $loan->planned_return_date->format('d M Y') }}</p>
        @if ($loan->returned_at)
          <p><strong>Tanggal Dikembalikan:</strong> {{ $loan->returned_at->format('d M Y') }}</p>
        @endif
        <p><strong>Keperluan:</strong> {{ $loan->purpose }}</p>
        @if ($loan->admin_note)
          <p><strong>Catatan Admin:</strong> {{ $loan->admin_note }}</p>
        @endif
        @if ($loan->return_note)
          <p><strong>Catatan Pengembalian:</strong> {{ $loan->return_note }}</p>
        @endif
      </div>

      <div class="card">
        <h2>Barang yang Dipinjam</h2>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th class="center">Jumlah</th>
                <th class="center">Kondisi Kembali</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($loan->loanItems as $li)
                <tr>
                  <td><code>{{ $li->item?->code }}</code></td>
                  <td><strong>{{ $li->item?->name }}</strong></td>
                  <td>{{ $li->item?->category?->name }}</td>
                  <td class="center">{{ $li->quantity }} unit</td>
                  <td class="center">{{ $li->return_condition_label }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-layout>
