<?php

namespace App\Exports;

use App\Models\Loan;
use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LoansReportExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        private readonly Collection $loans,
    ) {}

    public function collection(): Enumerable
    {
        return $this->loans;
    }

    public function title(): string
    {
        return 'Laporan SIPINJAM';
    }

    public function headings(): array
    {
        return [
            'Kode Peminjaman',
            'Nama Peminjam',
            'Divisi',
            'Tanggal Pinjam',
            'Rencana Kembali',
            'Tanggal Kembali',
            'Status',
            'Daftar Barang (Jumlah)',
            'Kondisi Kembali',
            'Keperluan',
            'Disetujui Oleh',
        ];
    }

    public function map(mixed $row): array
    {
        /** @var Loan $row */
        $itemsSummary = $row->loanItems
            ->map(fn ($li) => ($li->item?->name ?? '-') . ' (' . $li->quantity . ' unit)')
            ->implode('; ');

        $conditionsSummary = $row->loanItems
            ->map(fn ($li) => ($li->item?->code ?? '-') . ': ' . $li->return_condition_label)
            ->implode('; ');

        $statusText = $row->is_overdue
            ? "Terlambat (+{$row->late_days} hari)"
            : $row->display_status;

        return [
            $row->loan_code,
            $row->user?->name ?? '-',
            $row->user?->department ?? '-',
            $row->loan_date?->format('d/m/Y') ?? '-',
            $row->planned_return_date?->format('d/m/Y') ?? '-',
            $row->returned_at?->format('d/m/Y') ?? '-',
            $statusText,
            $itemsSummary ?: '-',
            $row->status === Loan::STATUS_DIKEMBALIKAN ? $conditionsSummary : '-',
            $row->purpose,
            $row->approver?->name ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1D4ED8'],
                ],
            ],
        ];
    }
}
