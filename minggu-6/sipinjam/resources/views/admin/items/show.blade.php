<x-layout title="Detail Barang">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">{{ $item->code }} &middot; {{ $item->category?->name }}</span>
        <h1>{{ $item->name }}</h1>
      </div>
      <div class="actions">
        <a href="{{ route('admin.items.edit', $item) }}" class="btn">Edit Barang</a>
        <a href="{{ route('admin.items.index') }}" class="btn btn-soft">&larr; Kembali</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <div class="grid-2">
        <div class="card">
          @if ($item->photo)
            <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="item-photo" />
          @else
            <div class="item-photo-placeholder">
              <div>{{ $item->code }}</div>
              <small>{{ $item->category?->name }}</small>
            </div>
          @endif
        </div>

        <div class="card">
          <h2>Informasi Barang</h2>
          <p class="muted">{{ $item->description ?: 'Belum ada deskripsi.' }}</p>
          <div class="actions">
            <span class="badge {{ $item->condition_badge_class }}">Kondisi: {{ $item->condition_label }}</span>
            <span class="badge {{ $item->stock > 0 ? 'badge-info' : 'badge-danger' }}">Stok Tersedia: {{ $item->stock }} unit</span>
            <span class="badge badge-warn">Sedang Dipinjam: {{ $item->activeBorrowedQuantity() }} unit</span>
          </div>
        </div>
      </div>

      <div class="card">
        <h2>Riwayat Peminjaman Terakhir</h2>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th class="center">Jumlah</th>
                <th class="center">Status</th>
                <th class="center">Kondisi Kembali</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($item->loanItems as $li)
                <tr class="{{ $li->loan?->is_overdue ? 'row-overdue' : '' }}">
                  <td>
                    @if ($li->loan)
                      <a href="{{ route('admin.loans.show', $li->loan) }}" class="link-primary"><strong>{{ $li->loan->loan_code }}</strong></a>
                    @endif
                  </td>
                  <td>{{ $li->loan?->user?->name ?? '-' }}</td>
                  <td>{{ $li->loan?->loan_date?->format('d M Y') }}</td>
                  <td>{{ $li->loan?->planned_return_date?->format('d M Y') }}</td>
                  <td class="center">{{ $li->quantity }} unit</td>
                  <td class="center">
                    @if ($li->loan)
                      <span class="badge {{ $li->loan->status_badge_class }}">
                        {{ $li->loan->display_status }}
                        @if ($li->loan->is_overdue) (+{{ $li->loan->late_days }} hr) @endif
                      </span>
                    @endif
                  </td>
                  <td class="center">{{ $li->return_condition_label }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="center muted">Barang ini belum pernah dipinjam.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-layout>
