<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LoansReportExport;
use App\Http\Controllers\Controller;
use App\Models\Loan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    private function extractFilters(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['nullable', 'in:menunggu,dipinjam,terlambat,dikembalikan,ditolak'],
        ]);

        return [
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'] ?? null,
        ];
    }

    private function queryFilteredLoans(array $filters)
    {
        return Loan::query()
            ->with(['user', 'approver', 'loanItems.item'])
            ->filterReport($filters['start_date'], $filters['end_date'], $filters['status'])
            ->orderByDesc('loan_date')
            ->orderByDesc('id');
    }

    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $loans = $this->queryFilteredLoans($filters)->get();

        $summary = [
            'total' => $loans->count(),
            'dipinjam' => $loans->where('status', Loan::STATUS_DIPINJAM)->count(),
            'terlambat' => $loans->filter(fn (Loan $l) => $l->is_overdue)->count(),
            'dikembalikan' => $loans->where('status', Loan::STATUS_DIKEMBALIKAN)->count(),
            'menunggu' => $loans->where('status', Loan::STATUS_MENUNGGU)->count(),
            'ditolak' => $loans->where('status', Loan::STATUS_DITOLAK)->count(),
        ];

        return view('admin.reports.index', compact('loans', 'filters', 'summary'));
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $this->extractFilters($request);
        $loans = $this->queryFilteredLoans($filters)->get();

        $summary = [
            'total' => $loans->count(),
            'dipinjam' => $loans->where('status', Loan::STATUS_DIPINJAM)->count(),
            'terlambat' => $loans->filter(fn (Loan $l) => $l->is_overdue)->count(),
            'dikembalikan' => $loans->where('status', Loan::STATUS_DIKEMBALIKAN)->count(),
        ];

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'loans' => $loans,
            'filters' => $filters,
            'summary' => $summary,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-sipinjam-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $this->extractFilters($request);
        $loans = $this->queryFilteredLoans($filters)->get();

        $filename = 'laporan-sipinjam-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new LoansReportExport($loans), $filename);
    }
}
