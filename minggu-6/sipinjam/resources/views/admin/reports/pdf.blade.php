<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Laporan Peminjaman SIPINJAM</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; margin: 0; }
    .header { border-bottom: 2px solid #1d4ed8; padding-bottom: 10px; margin-bottom: 14px; }
    .header h1 { margin: 0 0 4px 0; font-size: 18px; color: #1d4ed8; }
    .header p { margin: 0; color: #475569; font-size: 10px; }
    .meta { margin-bottom: 12px; width: 100%; border-collapse: collapse; }
    .meta td { padding: 4px 8px; background: #f1f5f9; border: 1px solid #cbd5e1; font-size: 10px; }
    table.report { width: 100%; border-collapse: collapse; }
    table.report th, table.report td { border: 1px solid #cbd5e1; padding: 6px 7px; vertical-align: top; }
    table.report th { background: #1d4ed8; color: #ffffff; text-align: left; font-size: 10px; }
    .center { text-align: center; }
    .badge { display: inline-block; padding: 2px 6px; border-radius: 999px; font-size: 9px; font-weight: bold; }
    .badge-danger { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }
    .badge-info { background: #dbeafe; color: #1d4ed8; }
    .badge-success { background: #dcfce7; color: #15803d; }
    .badge-warn { background: #fef3c7; color: #b45309; }
    .badge-draft { background: #e2e8f0; color: #334155; }
    .footer { margin-top: 16px; font-size: 9px; color: #64748b; text-align: right; }
  </style>
</head>
<body>
  <div class="header">
    <h1>SIPINJAM &mdash; Laporan Peminjaman Inventaris Kantor Udacoding</h1>
    <p>
      Periode: {{ $filters['start_date'] ? \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'Awal' }}
      s.d. {{ $filters['end_date'] ? \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'Sekarang' }}
      | Status: {{ $filters['status'] ? ucfirst($filters['status']) : 'Semua' }}
      | Dicetak: {{ $generatedAt->format('d/m/Y H:i') }}
    </p>
  </div>

  <table class="meta">
    <tr>
      <td><strong>Total Transaksi:</strong> {{ $summary['total'] }}</td>
      <td><strong>Sedang Dipinjam:</strong> {{ $summary['dipinjam'] }}</td>
      <td><strong>Terlambat:</strong> {{ $summary['terlambat'] }}</td>
      <td><strong>Dikembalikan:</strong> {{ $summary['dikembalikan'] }}</td>
    </tr>
  </table>

  <table class="report">
    <thead>
      <tr>
        <th class="center" style="width: 24px;">No</th>
        <th style="width: 95px;">Kode</th>
        <th style="width: 110px;">Peminjam</th>
        <th style="width: 65px;">Tgl Pinjam</th>
        <th style="width: 65px;">Rencana</th>
        <th style="width: 65px;">Kembali</th>
        <th>Barang &amp; Jumlah</th>
        <th style="width: 120px;">Keperluan</th>
        <th class="center" style="width: 85px;">Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($loans as $index => $loan)
        <tr>
          <td class="center">{{ $index + 1 }}</td>
          <td><strong>{{ $loan->loan_code }}</strong></td>
          <td>{{ $loan->user?->name }}<br /><span style="color:#64748b;font-size:9px;">{{ $loan->user?->department }}</span></td>
          <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
          <td>{{ $loan->planned_return_date->format('d/m/Y') }}</td>
          <td>{{ $loan->returned_at?->format('d/m/Y') ?? '-' }}</td>
          <td>
            @foreach ($loan->loanItems as $li)
              <div>&bull; {{ $li->item?->name }} ({{ $li->quantity }} unit)</div>
            @endforeach
          </td>
          <td>{{ $loan->purpose }}</td>
          <td class="center">
            <span class="badge {{ $loan->status_badge_class }}">
              {{ $loan->display_status }}
              @if ($loan->is_overdue) (+{{ $loan->late_days }} hr) @endif
            </span>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="9" class="center">Tidak ada data peminjaman pada periode ini.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    Dokumen ini dibuat otomatis oleh SIPINJAM Udacoding.
  </div>
</body>
</html>
