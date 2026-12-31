<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category_id', 'availability']);

        $items = Item::query()
            ->with('category')
            ->filter($filters)
            ->orderByDesc('stock')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::withCount('items')->orderBy('name')->get();

        return view('borrower.catalog', compact('items', 'categories', 'filters'));
    }
}
