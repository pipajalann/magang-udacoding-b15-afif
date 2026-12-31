<x-layout title="Riwayat Peminjaman Saya">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Panel Staf / Peminjam</span>
        <h1>Status &amp; Riwayat Peminjaman</h1>
      </div>
      <a href="{{ route('borrower.loans.create') }}" class="btn">+ Ajukan Peminjaman</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <form method="GET" class="card filter-bar">
        <div class="field">
          <label for="status">Filter Status</label>
          <select id="status" name="status">
            <option value="">Semua Status</option>
            <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
            <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
            <option value="terlambat" @selected($status === 'terlambat')>Terlambat</option>
            <option value="dikembalikan" @selected($status === 'dikembalikan')>Dikembalikan</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
          </select>
        </div>
        <div class="actions">
          <button type="submit" class="btn">Filter</button>
          <a href="{{ route('borrower.loans.index') }}" class="btn btn-soft">Reset</a>
        </div>
      </form>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Daftar Barang</th>
                <th class="center">Status</th>
                <th class="center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($loans as $loan)
                <tr class="{{ $loan->is_overdue ? 'row-overdue' : '' }}">
                  <td><strong>{{ $loan->loan_code }}</strong></td>
                  <td>{{ $loan->loan_date->format('d M Y') }}</td>
                  <td>
                    {{ $loan->planned_return_date->format('d M Y') }}
                    @if ($loan->returned_at)
                      <br /><span class="muted small">Kembali: {{ $loan->returned_at->format('d M Y') }}</span>
                    @endif
                  </td>
                  <td>
                    @foreach ($loan->loanItems as $li)
                      <div class="small">&bull; {{ $li->item?->name }} (<strong>{{ $li->quantity }}</strong>)</div>
                    @endforeach
                  </td>
                  <td class="center">
                    <span class="badge {{ $loan->status_badge_class }}">
                      {{ $loan->display_status }}
                      @if ($loan->is_overdue) (+{{ $loan->late_days }} hr) @endif
                    </span>
                  </td>
                  <td class="center">
                    <a href="{{ route('borrower.loans.show', $loan) }}" class="btn btn-sm btn-soft">Detail</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="center muted">Anda belum memiliki riwayat peminjaman.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @include('partials.pagination', ['paginator' => $loans])
      </div>
    </div>
  </section>
</x-layout>
