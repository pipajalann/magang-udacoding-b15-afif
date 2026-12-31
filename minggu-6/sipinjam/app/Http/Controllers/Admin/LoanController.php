<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        $loans = Loan::query()
            ->with(['user', 'approver', 'loanItems.item'])
            ->filterStatus($status ?: null)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('loan_code', 'like', "%{$search}%")
                        ->orWhere('purpose', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.loans.index', compact('loans', 'status', 'search'));
    }

    public function show(Loan $loan): View
    {
        $loan->load(['user', 'approver', 'loanItems.item.category']);

        return view('admin.loans.show', compact('loan'));
    }

    public function approve(Request $request, Loan $loan): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($request, $loan, $validated): void {
                $lockedLoan = Loan::with('loanItems')->lockForUpdate()->findOrFail($loan->id);

                if ($lockedLoan->status !== Loan::STATUS_MENUNGGU) {
                    throw new RuntimeException('Pengajuan ini sudah diproses sebelumnya.');
                }

                $itemIds = $lockedLoan->loanItems->pluck('item_id')->sort()->values()->all();
                $items = Item::whereIn('id', $itemIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($lockedLoan->loanItems as $loanItem) {
                    $item = $items->get($loanItem->item_id);
                    if (! $item || $item->stock < $loanItem->quantity) {
                        $available = $item ? $item->stock : 0;
                        $name = $item ? $item->name : 'Barang';

                        throw new RuntimeException(
                            "Stok '{$name}' tidak mencukupi untuk disetujui (tersedia: {$available}, diminta: {$loanItem->quantity})."
                        );
                    }
                }

                foreach ($lockedLoan->loanItems as $loanItem) {
                    $items->get($loanItem->item_id)->decrement('stock', $loanItem->quantity);
                }

                $lockedLoan->update([
                    'status' => Loan::STATUS_DIPINJAM,
                    'approved_by' => $request->user()->id,
                    'admin_note' => $validated['admin_note'] ?? null,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.loans.show', $loan)
            ->with('sukses', "Pengajuan {$loan->loan_code} disetujui dan stok barang otomatis dikurangi.");
    }

    public function reject(Request $request, Loan $loan): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'admin_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($loan->status !== Loan::STATUS_MENUNGGU) {
            return back()->with('error', 'Hanya pengajuan berstatus Menunggu yang dapat ditolak.');
        }

        $loan->update([
            'status' => Loan::STATUS_DITOLAK,
            'approved_by' => $request->user()->id,
            'admin_note' => $validated['admin_note'],
        ]);

        return redirect()->route('admin.loans.show', $loan)
            ->with('sukses', "Pengajuan {$loan->loan_code} telah ditolak.");
    }

    public function returnLoan(Request $request, Loan $loan): RedirectResponse
    {
        $validated = $request->validate([
            'returned_at' => ['required', 'date', 'after_or_equal:' . $loan->loan_date->toDateString()],
            'return_note' => ['nullable', 'string', 'max:500'],
            'conditions' => ['required', 'array'],
            'conditions.*' => ['required', Rule::in(array_keys(Item::CONDITIONS))],
        ], [
            'returned_at.required' => 'Tanggal pengembalian wajib diisi.',
            'returned_at.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.',
            'conditions.required' => 'Kondisi setiap barang saat dikembalikan wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($loan, $validated): void {
                $lockedLoan = Loan::with('loanItems')->lockForUpdate()->findOrFail($loan->id);

                if ($lockedLoan->status !== Loan::STATUS_DIPINJAM) {
                    throw new RuntimeException('Hanya peminjaman berstatus Dipinjam yang dapat dicatat pengembaliannya.');
                }

                $itemIds = $lockedLoan->loanItems->pluck('item_id')->sort()->values()->all();
                $items = Item::whereIn('id', $itemIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($lockedLoan->loanItems as $loanItem) {
                    $returnCondition = $validated['conditions'][$loanItem->id] ?? 'baik';

                    $loanItem->update([
                        'return_condition' => $returnCondition,
                    ]);

                    $item = $items->get($loanItem->item_id);
                    if ($item) {
                        $item->increment('stock', $loanItem->quantity);

                        // Jika barang kembali dalam kondisi rusak, catat juga di master barang
                        if (in_array($returnCondition, ['rusak_ringan', 'rusak_berat'], true)) {
                            $item->update(['condition' => $returnCondition]);
                        }
                    }
                }

                $lockedLoan->update([
                    'status' => Loan::STATUS_DIKEMBALIKAN,
                    'returned_at' => $validated['returned_at'],
                    'return_note' => $validated['return_note'] ?? null,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.loans.show', $loan)
            ->with('sukses', "Pengembalian {$loan->loan_code} berhasil dicatat dan stok barang otomatis bertambah kembali.");
    }
}
