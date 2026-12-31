<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();

        $loans = Loan::query()
            ->where('user_id', $request->user()->id)
            ->with(['loanItems.item', 'approver'])
            ->filterStatus($status ?: null)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('borrower.loans.index', compact('loans', 'status'));
    }

    public function create(Request $request): View
    {
        $availableItems = Item::query()
            ->with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $preselectedItemId = $request->integer('item_id') ?: null;

        return view('borrower.loans.create', compact('availableItems', 'preselectedItemId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'loan_date' => ['required', 'date'],
            'planned_return_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'purpose' => ['required', 'string', 'min:5', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'integer', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'loan_date.required' => 'Tanggal pinjam wajib diisi.',
            'planned_return_date.required' => 'Tanggal rencana kembali wajib diisi.',
            'planned_return_date.after_or_equal' => 'Tanggal rencana kembali tidak boleh lebih awal dari tanggal pinjam.',
            'purpose.required' => 'Keperluan peminjaman wajib diisi.',
            'purpose.min' => 'Keperluan minimal 5 karakter.',
            'items.required' => 'Pilih minimal 1 barang untuk dipinjam.',
            'items.*.item_id.required' => 'Barang wajib dipilih.',
            'items.*.quantity.min' => 'Jumlah pinjam minimal 1.',
        ]);

        // Gabungkan jumlah jika user memilih barang yang sama di lebih dari 1 baris
        $requestedQuantities = [];
        foreach ($validated['items'] as $row) {
            $itemId = (int) $row['item_id'];
            $qty = (int) $row['quantity'];
            $requestedQuantities[$itemId] = ($requestedQuantities[$itemId] ?? 0) + $qty;
        }

        $itemsMap = Item::whereIn('id', array_keys($requestedQuantities))->get()->keyBy('id');

        foreach ($requestedQuantities as $itemId => $qty) {
            $item = $itemsMap->get($itemId);
            if (! $item || $qty > $item->stock) {
                $available = $item ? $item->stock : 0;
                $name = $item ? $item->name : 'Barang';

                throw ValidationException::withMessages([
                    'items' => "Jumlah pinjam untuk '{$name}' ({$qty}) melebihi stok tersedia ({$available}).",
                ]);
            }
        }

        $loan = DB::transaction(function () use ($request, $validated, $requestedQuantities): Loan {
            $loan = Loan::create([
                'loan_code' => Loan::generateLoanCode(),
                'user_id' => $request->user()->id,
                'loan_date' => $validated['loan_date'],
                'planned_return_date' => $validated['planned_return_date'],
                'status' => Loan::STATUS_MENUNGGU,
                'purpose' => $validated['purpose'],
            ]);

            foreach ($requestedQuantities as $itemId => $qty) {
                LoanItem::create([
                    'loan_id' => $loan->id,
                    'item_id' => $itemId,
                    'quantity' => $qty,
                ]);
            }

            return $loan;
        });

        return redirect()->route('borrower.loans.show', $loan)
            ->with('sukses', "Pengajuan peminjaman {$loan->loan_code} berhasil dikirim dan menunggu persetujuan admin.");
    }

    public function show(Request $request, Loan $loan): View
    {
        if ($loan->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak dapat melihat peminjaman milik pengguna lain.');
        }

        $loan->load(['loanItems.item.category', 'approver']);

        return view('borrower.loans.show', compact('loan'));
    }
}
