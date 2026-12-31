<x-layout title="Laporan Peminjaman">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Laporan &amp; Rekapitulasi</span>
        <h1>Laporan Peminjaman Inventaris</h1>
      </div>
      <div class="actions">
        <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn btn-danger">Ekspor PDF</a>
        <a href="{{ route('admin.reports.excel', request()->query()) }}" class="btn btn-success">Ekspor Excel (.xlsx)</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <form method="GET" class="card filter-bar">
        <div class="field">
          <label for="start_date">Dari Tanggal Pinjam</label>
          <input type="date" id="start_date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" />
        </div>

        <div class="field">
          <label for="end_date">Sampai Tanggal Pinjam</label>
          <input type="date" id="end_date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" />
        </div>

        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status">
            <option value="">Semua Status</option>
            <option value="menunggu" @selected(($filters['status'] ?? '') === 'menunggu')>Menunggu</option>
            <option value="dipinjam" @selected(($filters['status'] ?? '') === 'dipinjam')>Dipinjam</option>
            <option value="terlambat" @selected(($filters['status'] ?? '') === 'terlambat')>Terlambat</option>
            <option value="dikembalikan" @selected(($filters['status'] ?? '') === 'dikembalikan')>Dikembalikan</option>
            <option value="ditolak" @selected(($filters['status'] ?? '') === 'ditolak')>Ditolak</option>
          </select>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Terapkan Filter</button>
          <a href="{{ route('admin.reports.index') }}" class="btn btn-soft">Reset</a>
        </div>
      </form>

      <div class="grid-4">
        <div class="card stat-card">
          <span class="muted small">Total Transaksi</span>
          <div class="stat-number">{{ $summary['total'] }}</div>
        </div>
        <div class="card stat-card">
          <span class="muted small">Sedang Dipinjam</span>
          <div class="stat-number teal">{{ $summary['dipinjam'] }}</div>
        </div>
        <div class="card stat-card {{ $summary['terlambat'] > 0 ? 'card-danger' : '' }}">
          <span class="muted small">Terlambat</span>
          <div class="stat-number danger">{{ $summary['terlambat'] }}</div>
        </div>
        <div class="card stat-card">
          <span class="muted small">Dikembalikan</span>
          <div class="stat-number">{{ $summary['dikembalikan'] }}</div>
        </div>
      </div>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Tgl Kembali</th>
                <th>Daftar Barang</th>
                <th class="center">Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($loans as $loan)
                <tr class="{{ $loan->is_overdue ? 'row-overdue' : '' }}">
                  <td><strong>{{ $loan->loan_code }}</strong></td>
                  <td>
                    <strong>{{ $loan->user?->name }}</strong><br />
                    <span class="muted small">{{ $loan->user?->department }}</span>
                  </td>
                  <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                  <td>{{ $loan->planned_return_date->format('d/m/Y') }}</td>
                  <td>{{ $loan->returned_at?->format('d/m/Y') ?? '-' }}</td>
                  <td>
                    @foreach ($loan->loanItems as $li)
                      <div class="small">&bull; {{ $li->item?->name }} ({{ $li->quantity }} unit)</div>
                    @endforeach
                  </td>
                  <td class="center">
                    <span class="badge {{ $loan->status_badge_class }}">
                      {{ $loan->display_status }}
                      @if ($loan->is_overdue) (+{{ $loan->late_days }} hr) @endif
                    </span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="center muted">Tidak ada transaksi pada rentang filter ini.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-layout>
