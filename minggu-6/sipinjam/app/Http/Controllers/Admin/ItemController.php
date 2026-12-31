<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category_id', 'condition', 'availability']);

        $items = Item::query()
            ->with('category')
            ->withSum(['loanItems as borrowed_units' => fn ($q) => $q->whereHas('loan', fn ($l) => $l->where('status', 'dipinjam'))], 'quantity')
            ->filter($filters)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.items.index', compact('items', 'categories', 'filters'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $nextCode = Item::generateCode();

        return view('admin.items.create', compact('categories', 'nextCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:2', 'max:160'],
            'condition' => ['required', Rule::in(array_keys(Item::CONDITIONS))],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'description' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama barang wajib diisi.',
            'stock.min' => 'Stok minimal 0.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $ext = $request->file('photo')->getClientOriginalExtension();
            $photoPath = $request->file('photo')->storeAs('items', Str::random(40) . '.' . $ext, 'public');
        }

        $item = Item::create([
            'category_id' => $validated['category_id'],
            'code' => Item::generateCode(),
            'name' => $validated['name'],
            'condition' => $validated['condition'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'photo' => $photoPath,
        ]);

        return redirect()->route('admin.items.index')
            ->with('sukses', "Barang '{$item->name}' berhasil ditambahkan dengan kode {$item->code}.");
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'loanItems' => fn ($q) => $q->with('loan.user')->latest()->limit(10)]);

        return view('admin.items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:2', 'max:160'],
            'condition' => ['required', Rule::in(array_keys(Item::CONDITIONS))],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'description' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = $item->photo;
        if ($request->hasFile('photo')) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $ext = $request->file('photo')->getClientOriginalExtension();
            $photoPath = $request->file('photo')->storeAs('items', Str::random(40) . '.' . $ext, 'public');
        }

        $item->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'condition' => $validated['condition'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'photo' => $photoPath,
        ]);

        return redirect()->route('admin.items.index')
            ->with('sukses', "Barang '{$item->name}' ({$item->code}) berhasil diperbarui.");
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->isCurrentlyBorrowed()) {
            return back()->with('error', "Barang '{$item->name}' tidak dapat dihapus karena sedang dipinjam.");
        }

        if ($item->hasPendingLoans()) {
            return back()->with('error', "Barang '{$item->name}' tidak dapat dihapus karena masih ada di pengajuan peminjaman yang menunggu persetujuan.");
        }

        if ($item->loanItems()->exists()) {
            return back()->with('error', "Barang '{$item->name}' tidak dapat dihapus karena tercatat pada riwayat peminjaman.");
        }

        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }

        $name = $item->name;
        $item->delete();

        return redirect()->route('admin.items.index')
            ->with('sukses', "Barang '{$name}' berhasil dihapus.");
    }
}
