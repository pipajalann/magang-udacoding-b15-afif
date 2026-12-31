<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanItem;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalItems = Item::count();
        $totalStockUnits = (int) Item::sum('stock');
        $totalCategories = Category::count();

        $activeLoansCount = Loan::where('status', Loan::STATUS_DIPINJAM)->count();
        $borrowedUnitsCount = (int) LoanItem::whereHas('loan', fn ($q) => $q->where('status', Loan::STATUS_DIPINJAM))
            ->sum('quantity');
        $overdueLoansCount = Loan::overdue()->count();
        $pendingLoansCount = Loan::where('status', Loan::STATUS_MENUNGGU)->count();

        // 5 barang paling sering dipinjam (transaksi yang pernah disetujui: dipinjam & dikembalikan)
        $topBorrowedItems = LoanItem::query()
            ->select(
                'item_id',
                DB::raw('COUNT(DISTINCT loan_id) as borrow_count'),
                DB::raw('SUM(quantity) as total_quantity')
            )
            ->whereHas('loan', fn ($q) => $q->whereIn('status', [
                Loan::STATUS_DIPINJAM,
                Loan::STATUS_DIKEMBALIKAN,
            ]))
            ->groupBy('item_id')
            ->orderByDesc('borrow_count')
            ->orderByDesc('total_quantity')
            ->with('item.category')
            ->limit(5)
            ->get();

        $overdueLoans = Loan::with(['user', 'loanItems.item'])
            ->overdue()
            ->orderBy('planned_return_date')
            ->limit(5)
            ->get();

        $pendingLoans = Loan::with(['user', 'loanItems.item'])
            ->where('status', Loan::STATUS_MENUNGGU)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalItems',
            'totalStockUnits',
            'totalCategories',
            'activeLoansCount',
            'borrowedUnitsCount',
            'overdueLoansCount',
            'pendingLoansCount',
            'topBorrowedItems',
            'overdueLoans',
            'pendingLoans'
        ));
    }
}
