<x-layout title="Detail Peminjaman">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge {{ $loan->status_badge_class }}">
          {{ $loan->display_status }}
          @if ($loan->is_overdue) (+{{ $loan->late_days }} hari) @endif
        </span>
        <h1>Peminjaman {{ $loan->loan_code }}</h1>
      </div>
      <a href="{{ route('admin.loans.index') }}" class="btn btn-soft">&larr; Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      @if ($loan->is_overdue)
        <div class="alert alert-error">
          Peminjaman ini sudah <strong>TERLAMBAT {{ $loan->late_days }} hari</strong> dari tanggal rencana kembali ({{ $loan->planned_return_date->format('d M Y') }}).
        </div>
      @endif

      <div class="grid-2">
        <div class="card">
          <h2>Informasi Peminjaman</h2>
          <p><strong>Peminjam:</strong> {{ $loan->user?->name }} ({{ $loan->user?->department ?? '-' }})</p>
          <p><strong>Kontak:</strong> {{ $loan->user?->email }} &middot; {{ $loan->user?->phone ?? '-' }}</p>
          <p><strong>Tanggal Pinjam:</strong> {{ $loan->loan_date->format('d M Y') }}</p>
          <p><strong>Rencana Kembali:</strong> {{ $loan->planned_return_date->format('d M Y') }}</p>
          @if ($loan->returned_at)
            <p><strong>Tanggal Kembali Aktual:</strong> {{ $loan->returned_at->format('d M Y') }}</p>
          @endif
          <p><strong>Keperluan:</strong> {{ $loan->purpose }}</p>
          @if ($loan->approver)
            <p><strong>Diproses Oleh:</strong> {{ $loan->approver->name }}</p>
          @endif
          @if ($loan->admin_note)
            <p><strong>Catatan Admin:</strong> {{ $loan->admin_note }}</p>
          @endif
          @if ($loan->return_note)
            <p><strong>Catatan Pengembalian:</strong> {{ $loan->return_note }}</p>
          @endif
        </div>

        <div class="card">
          <h2>Daftar Barang</h2>
          <div class="table-wrap">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Kode &amp; Nama</th>
                  <th class="center">Jumlah</th>
                  <th class="center">Stok Kini</th>
                  <th class="center">Kondisi Kembali</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($loan->loanItems as $li)
                  <tr>
                    <td>
                      <strong>{{ $li->item?->name }}</strong><br />
                      <span class="muted small">{{ $li->item?->code }} &middot; {{ $li->item?->category?->name }}</span>
                    </td>
                    <td class="center"><strong>{{ $li->quantity }}</strong></td>
                    <td class="center">{{ $li->item?->stock }} unit</td>
                    <td class="center">{{ $li->return_condition_label }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      @if ($loan->status === \App\Models\Loan::STATUS_MENUNGGU)
        <div class="grid-2">
          <div class="card form-card">
            <h2>Setujui Pengajuan</h2>
            <p class="muted small">Menyetujui akan mengurangi stok barang secara otomatis di dalam <code>DB::transaction()</code>.</p>
            <form method="POST" action="{{ route('admin.loans.approve', $loan) }}" class="stack">
              @csrf
              <div class="field">
                <label for="approve_note">Catatan Persetujuan (Opsional)</label>
                <textarea id="approve_note" name="admin_note" rows="2" placeholder="Contoh: Harap kembalikan beserta charger...">{{ old('admin_note') }}</textarea>
              </div>
              <button type="submit" class="btn btn-success">Setujui &amp; Kurangi Stok</button>
            </form>
          </div>

          <div class="card form-card">
            <h2>Tolak Pengajuan</h2>
            <p class="muted small">Stok barang tidak akan berubah jika pengajuan ditolak.</p>
            <form method="POST" action="{{ route('admin.loans.reject', $loan) }}" class="stack">
              @csrf
              <div class="field">
                <label for="reject_note">Alasan Penolakan *</label>
                <textarea id="reject_note" name="admin_note" rows="2" placeholder="Jelaskan alasan penolakan..." required>{{ old('admin_note') }}</textarea>
              </div>
              <button type="submit" class="btn btn-danger">Tolak Pengajuan</button>
            </form>
          </div>
        </div>
      @endif

      @if ($loan->status === \App\Models\Loan::STATUS_DIPINJAM)
        <div class="card form-card">
          <h2>Catat Pengembalian Barang</h2>
          <p class="muted small">Mencatat pengembalian akan menyimpan kondisi setiap barang dan menambah stok kembali dalam <code>DB::transaction()</code>.</p>

          <form method="POST" action="{{ route('admin.loans.return', $loan) }}" class="stack">
            @csrf

            <div class="grid-2">
              <div class="field">
                <label for="returned_at">Tanggal Kembali *</label>
                <input type="date" id="returned_at" name="returned_at" value="{{ old('returned_at', now()->toDateString()) }}" min="{{ $loan->loan_date->toDateString() }}" required />
              </div>
              <div class="field">
                <label for="return_note">Catatan Pengembalian</label>
                <input type="text" id="return_note" name="return_note" value="{{ old('return_note') }}" placeholder="Contoh: Kembali lengkap beserta aksesoris" />
              </div>
            </div>

            <div class="stack-sm">
              <strong>Kondisi Setiap Barang Saat Dikembalikan *</strong>
              @foreach ($loan->loanItems as $li)
                <div class="loan-item-row" style="grid-template-columns: 1fr 14rem;">
                  <div>
                    <strong>{{ $li->item?->name }}</strong> ({{ $li->item?->code }}) &mdash; {{ $li->quantity }} unit
                  </div>
                  <div class="field">
                    <select name="conditions[{{ $li->id }}]" required>
                      @foreach (\App\Models\Item::CONDITIONS as $val => $label)
                        <option value="{{ $val }}" @selected(old("conditions.{$li->id}", 'baik') === $val)>{{ $label }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              @endforeach
            </div>

            <button type="submit" class="btn btn-teal">Konfirmasi Pengembalian &amp; Tambah Stok</button>
          </form>
        </div>
      @endif
    </div>
  </section>
</x-layout>
