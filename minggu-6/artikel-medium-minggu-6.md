# Biar Stok Nggak Minus Saat Dipinjam: Penerapan `DB::transaction` dan `lockForUpdate()` di Laravel (Studi Kasus SIPINJAM)

*Catatan belajar Minggu 6 Magang Web Development — Udacoding Batch 15*

---

Bayangkan kamu sedang membangun sistem peminjaman inventaris kantor seperti laptop, proyektor, dan kamera. Seorang staf mengajukan peminjaman **2 barang sekaligus**: 1 Proyektor Epson dan 2 USB-C Hub.

Kalau kita menulis logika persetujuan admin secara polos seperti ini:

```php
foreach ($loan->loanItems as $loanItem) {
    $loanItem->item->decrement('stock', $loanItem->quantity);
}
$loan->update(['status' => 'dipinjam']);
```

Sekilas terlihat bekerja. **Tapi di dunia nyata, kode seperti ini menyimpan 3 bom waktu:**

1. **Stok terlanjur berkurang sebagian (*partial failure*):** Bagaimana jika stok Proyektor cukup (sudah terlanjur dikurangi), lalu ternyata stok USB-C Hub kurang dan proses berhenti di tengah jalan? Data langsung tidak konsisten!
2. **Stok bisa menjadi minus (*race condition*):** Bagaimana jika dua admin membuka halaman yang sama, atau satu admin tidak sengaja mengklik tombol "Setujui" dua kali berturut-turut?
3. **Peminjam memilih barang yang sama di dua baris form:** Jika stok MacBook sisa 3, lalu peminjam memasukkan baris 1: MacBook (2 unit) dan baris 2: MacBook (2 unit), validasi per baris akan meloloskan keduanya padahal totalnya 4!

Saat mengerjakan proyek studi kasus **SIPINJAM** (Sistem Peminjaman Inventaris Kantor Udacoding) di Minggu 6 magang, masalah-masalah inilah yang menjadi pelajaran paling berharga. Berikut cara mengatasinya dengan rapi di Laravel.

---

## 1. Gabungkan Barang Duplikat Sebelum Cek Stok

Saat peminjam mengisi form multi-barang, jangan langsung mengecek stok per baris input. Gabungkan dulu jumlahnya berdasarkan `item_id`, baru bandingkan totalnya dengan stok yang tersedia:

```php
$requestedQuantities = [];
foreach ($validated['items'] as $row) {
    $itemId = (int) $row['item_id'];
    $qty = (int) $row['quantity'];
    $requestedQuantities[$itemId] = ($requestedQuantities[$itemId] ?? 0) + $qty;
}

$itemsMap = Item::whereIn('id', array_keys($requestedQuantities))->get()->keyBy('id');

foreach ($requestedQuantities as $itemId => $qty) {
    $item = $itemsMap->get($itemId);
    if (!$item || $qty > $item->stock) {
        throw ValidationException::withMessages([
            'items' => "Jumlah pinjam untuk '{$item->name}' ({$qty}) melebihi stok tersedia ({$item->stock}).",
        ]);
    }
}
```

Dengan trik sederhana ini, celah pengajuan ganda untuk barang yang sama langsung tertutup sejak awal.

---

## 2. Mengamankan Stok dengan `DB::transaction()` dan `lockForUpdate()`

Saat admin menyetujui pengajuan (`menunggu` → `dipinjam`), kita butuh jaminan **atomik** (*all-or-nothing*): kalau semua barang stoknya cukup, kurangi semua dan ubah status menjadi `dipinjam`; kalau ada satu saja yang kurang atau gagal, batalkan semuanya (*rollback*).

Di sinilah kombinasi **`DB::transaction()`** dan **pessimistic locking (`lockForUpdate()`)** bekerja:

```php
DB::transaction(function () use ($request, $loan, $validated): void {
    // 1. Kunci baris loan agar tidak bisa disetujui dua kali bersamaan
    $lockedLoan = Loan::with('loanItems')->lockForUpdate()->findOrFail($loan->id);

    if ($lockedLoan->status !== Loan::STATUS_MENUNGGU) {
        throw new RuntimeException('Pengajuan ini sudah diproses sebelumnya.');
    }

    // 2. Kunci baris barang secara terurut berdasarkan ID (mencegah deadlock)
    $itemIds = $lockedLoan->loanItems->pluck('item_id')->sort()->values()->all();
    $items = Item::whereIn('id', $itemIds)
        ->orderBy('id')
        ->lockForUpdate()
        ->get()
        ->keyBy('id');

    // 3. Validasi ulang stok SEBELUM mengurangi satu pun barang
    foreach ($lockedLoan->loanItems as $loanItem) {
        $item = $items->get($loanItem->item_id);
        if (!$item || $item->stock < $loanItem->quantity) {
            throw new RuntimeException(
                "Stok '{$item->name}' tidak mencukupi (tersedia: {$item->stock}, diminta: {$loanItem->quantity})."
            );
        }
    }

    // 4. Semua aman -> kurangi stok dan ubah status
    foreach ($lockedLoan->loanItems as $loanItem) {
        $items->get($loanItem->item_id)->decrement('stock', $loanItem->quantity);
    }

    $lockedLoan->update([
        'status' => Loan::STATUS_DIPINJAM,
        'approved_by' => $request->user()->id,
        'admin_note' => $validated['admin_note'] ?? null,
    ]);
});
```

Pola yang sama juga diterapkan saat **mencatat pengembalian**: kita mengunci `loans` dan `items` di dalam `DB::transaction()`, menyimpan kondisi tiap barang (`baik`, `rusak_ringan`, `rusak_berat`), lalu menambah kembali stok dengan `increment('stock', $loanItem->quantity)`.

Satu detail kecil yang bagus dibiasakan: selalu urutkan `orderBy('id')` sebelum memanggil `lockForUpdate()` saat mengunci beberapa baris sekaligus agar tidak terjadi *deadlock* antar transaksi.

---

## 3. Trik Bonus: Status "Terlambat" Otomatis Tanpa Cron Job

Fitur lain yang menarik di SIPINJAM adalah mendeteksi peminjaman yang melewati tanggal rencana kembali (*overdue*) dan menampilkannya dengan badge merah.

Alih-alih menyimpan kata `"terlambat"` secara statis di kolom `status` (yang berarti harus setup *cron job* tiap tengah malam), kita cukup menyimpan status murni (`menunggu`, `dipinjam`, `ditolak`, `dikembalikan`) dan menghitung keterlambatan secara dinamis lewat **Eloquent Accessor & Query Scope** di model `Loan`:

```php
protected function isOverdue(): Attribute
{
    return Attribute::get(function (): bool {
        return $this->status === self::STATUS_DIPINJAM
            && $this->planned_return_date !== null
            && $this->planned_return_date->lt(today());
    });
}

protected function lateDays(): Attribute
{
    return Attribute::get(fn (): int => $this->is_overdue
        ? (int) $this->planned_return_date->diffInDays(today())
        : 0
    );
}

public function scopeOverdue(Builder $query): Builder
{
    return $query
        ->where('status', self::STATUS_DIPINJAM)
        ->whereDate('planned_return_date', '<', today());
}
```

Hasilnya? Status **Terlambat (+N hari)** selalu akurat secara *real-time* di Dashboard Admin, Riwayat Peminjam, halaman Laporan, hingga file ekspor **PDF (`barryvdh/laravel-dompdf`)** dan **Excel (`maatwebsite/excel`)** — tanpa bergantung pada scheduler tambahan.

---

## 4. Memastikan Semuanya Aman Lewat Feature Test

Agar tidak cuma yakin di kepala, saya menulis **Feature Test** di PHPUnit untuk mensimulasikan seluruh alur:
- Peminjam mengajukan 2 barang sekaligus (ditolak jika melebihi stok).
- Admin menyetujui → stok otomatis berkurang.
- Admin mencoba menghapus barang yang sedang dipinjam → ditolak sistem.
- Admin mencatat pengembalian + kondisi barang → stok otomatis kembali seperti semula.
- Peminjaman yang melewati jatuh tempo → otomatis berstatus `Terlambat` dengan `badge-danger`.
- Filter laporan → menghasilkan file biner PDF dan `.xlsx` yang valid.

---

## Penutup

Membuat fitur CRUD itu baru langkah awal. Tantangan sebenarnya di backend adalah menjaga **integritas data** saat aplikasi dipakai banyak orang sekaligus. Membiasakan diri memakai `DB::transaction()`, `lockForUpdate()`, Eloquent Accessor/Scope, dan Feature Test membuat kode Laravel kita jauh lebih tenang saat dibawa ke dunia nyata.

Semoga catatan studi kasus SIPINJAM ini bermanfaat!

---

**Saran Tag Medium:** `Laravel` · `PHP` · `Database` · `Backend Development` · `Software Engineering`
