<x-layout title="Dashboard Admin">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Panel Admin Inventaris</span>
        <h1>Dashboard SIPINJAM</h1>
        <p class="muted">Ringkasan inventaris kantor, peminjaman aktif, keterlambatan, dan barang terpopuler.</p>
      </div>
      <div class="actions">
        <a href="{{ route('admin.items.create') }}" class="btn">+ Tambah Barang</a>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-teal">Laporan &amp; Ekspor</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <div class="grid-4">
        <div class="card stat-card">
          <span class="muted small">Total Jenis Barang</span>
          <div class="stat-number">{{ $totalItems }}</div>
          <span class="muted small">{{ $totalStockUnits }} unit tersedia &middot; {{ $totalCategories }} kategori</span>
        </div>

        <div class="card stat-card">
          <span class="muted small">Sedang Dipinjam</span>
          <div class="stat-number teal">{{ $activeLoansCount }}</div>
          <span class="muted small">{{ $borrowedUnitsCount }} unit berada di peminjam</span>
        </div>

        <div class="card stat-card {{ $overdueLoansCount > 0 ? 'card-danger' : '' }}">
          <span class="muted small">Peminjaman Terlambat</span>
          <div class="stat-number danger">{{ $overdueLoansCount }}</div>
          <span class="muted small">
            @if ($overdueLoansCount > 0)
              <span class="badge badge-danger">Perlu ditindaklanjuti</span>
            @else
              Tidak ada keterlambatan
            @endif
          </span>
        </div>

        <div class="card stat-card">
          <span class="muted small">Menunggu Persetujuan</span>
          <div class="stat-number warn">{{ $pendingLoansCount }}</div>
          <a href="{{ route('admin.loans.index', ['status' => 'menunggu']) }}" class="link-primary small">Tinjau pengajuan &rarr;</a>
        </div>
      </div>

      <div class="grid-2">
        <div class="card">
          <div class="row-between">
            <div>
              <h2>5 Barang Paling Sering Dipinjam</h2>
              <p class="muted small">Berdasarkan transaksi disetujui &amp; dikembalikan</p>
            </div>
            <a href="{{ route('admin.items.index') }}" class="link-primary small">Lihat semua</a>
          </div>

          <div class="table-wrap">
            <table class="data-table">
              <thead>
                <tr>
                  <th class="center">#</th>
                  <th>Barang</th>
                  <th class="center">Frekuensi</th>
                  <th class="center">Total Unit</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($topBorrowedItems as $index => $row)
                  <tr>
                    <td class="center"><strong>{{ $index + 1 }}</strong></td>
                    <td>
                      <strong>{{ $row->item?->name ?? '-' }}</strong><br />
                      <span class="muted small">{{ $row->item?->code }} &middot; {{ $row->item?->category?->name }}</span>
                    </td>
                    <td class="center"><span class="badge badge-info">{{ $row->borrow_count }}x</span></td>
                    <td class="center">{{ $row->total_quantity }} unit</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="center muted">Belum ada data peminjaman.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div class="card {{ $overdueLoans->isNotEmpty() ? 'card-danger' : '' }}">
          <div class="row-between">
            <div>
              <h2>Peminjaman Terlambat</h2>
              <p class="muted small">Melewati tanggal rencana kembali</p>
            </div>
            <a href="{{ route('admin.loans.index', ['status' => 'terlambat']) }}" class="link-primary small">Semua terlambat</a>
          </div>

          @forelse ($overdueLoans as $loan)
            <div class="card" style="padding: 0.9rem;">
              <div class="row-between">
                <div>
                  <strong>{{ $loan->loan_code }}</strong> &mdash; {{ $loan->user?->name }}
                  <p class="muted small">Rencana kembali: {{ $loan->planned_return_date->format('d M Y') }}</p>
                </div>
                <span class="badge badge-danger">Terlambat +{{ $loan->late_days }} hari</span>
              </div>
              <div class="row-between">
                <span class="small muted">{{ $loan->loanItems->count() }} jenis barang</span>
                <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-danger">Catat Pengembalian</a>
              </div>
            </div>
          @empty
            <p class="muted">Semua peminjaman aktif masih dalam batas waktu.</p>
          @endforelse
        </div>
      </div>

      <div class="card">
        <div class="row-between">
          <div>
            <h2>Pengajuan Menunggu Persetujuan</h2>
            <p class="muted small">Segera setujui atau tolak pengajuan staf berikut</p>
          </div>
          <a href="{{ route('admin.loans.index', ['status' => 'menunggu']) }}" class="link-primary small">Kelola semua &rarr;</a>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Barang Diminta</th>
                <th class="center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($pendingLoans as $loan)
                <tr>
                  <td><strong>{{ $loan->loan_code }}</strong></td>
                  <td>{{ $loan->user?->name }}<br /><span class="muted small">{{ $loan->user?->department }}</span></td>
                  <td>{{ $loan->loan_date->format('d M Y') }}</td>
                  <td>{{ $loan->planned_return_date->format('d M Y') }}</td>
                  <td>
                    @foreach ($loan->loanItems as $li)
                      <div>&bull; {{ $li->item?->name }} (<strong>{{ $li->quantity }}</strong>)</div>
                    @endforeach
                  </td>
                  <td class="center">
                    <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm">Proses</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="center muted">Tidak ada pengajuan yang menunggu persetujuan.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-layout>
