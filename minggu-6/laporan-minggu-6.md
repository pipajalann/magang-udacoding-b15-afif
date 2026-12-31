# Laporan Minggu 6 - Magang Udacoding Batch 15

- **Nama:** Afif Ananda Utama
- **Divisi:** Web Development
- **Repository GitHub:** [https://github.com/pipajalann/magang-udacoding-b15-afif](https://github.com/pipajalann/magang-udacoding-b15-afif)
- **Studi Kasus:** **SIPINJAM** — Sistem Peminjaman Barang / Inventaris Kantor Udacoding
- **Folder Tugas Minggu 6:** `minggu-6/sipinjam/`

---

## 1. Ringkasan Materi Minggu 6

Pada Minggu 6, saya membangun aplikasi studi kasus penuh dari nol bernama **SIPINJAM** (Sistem Peminjaman Inventaris Kantor Udacoding) menggunakan **Laravel 13**, **SQLite**, **DomPDF**, dan **Laravel Excel v4**:

1. **Perencanaan & Perancangan ERD (Bagian A):**
   - Menyusun dokumen [perencanaan.md](./perencanaan.md) berisi spesifikasi kebutuhan fitur untuk 2 role (`admin` dan `peminjam`), ERD 5 tabel (`users`, `categories`, `items`, `loans`, `loan_items`) beserta relasi dan aturan integritasnya, serta daftar route & halaman lengkap.
2. **Pengembangan Fitur Utama SIPINJAM (Bagian B):**
   - **Autentikasi & RBAC 2 Role:** Login dengan *rate limiting* (maks 5 gagal/menit), registrasi peminjam, logout aman, middleware `role:admin` & `role:peminjam`, serta halaman `403` kustom.
   - **CRUD Master Kategori & Barang:** Kode barang otomatis unik (`INV-0001`, dst.), upload foto ke Laravel Storage (`storage/app/public/items`), pencarian, filter (kategori, kondisi, stok), serta validasi **melarang penghapusan barang yang sedang dipinjam**.
   - **Peminjaman Multi-Barang & Validasi Stok:** Peminjam dapat memilih banyak barang sekaligus dalam satu form dinamis; sistem menggabungkan baris barang duplikat lalu memvalidasi agar jumlah tidak melebihi stok tersedia.
   - **Persetujuan, Penolakan & Pengembalian dengan `DB::transaction`:** Stok berkurang saat disetujui dan bertambah kembali saat pengembalian (beserta pencatatan kondisi tiap barang) menggunakan `DB::transaction()` + `lockForUpdate()`.
   - **Deteksi Keterlambatan Otomatis:** Peminjaman aktif yang melewati tanggal rencana kembali otomatis berstatus **Terlambat (+N hari)** dengan badge merah di seluruh halaman dan laporan.
   - **Dashboard Admin & Pelaporan PDF/Excel:** Dashboard menampilkan total barang, sedang dipinjam, terlambat, menunggu, serta **5 barang paling sering dipinjam**. Halaman laporan mendukung filter rentang tanggal & status serta ekspor **PDF** (`barryvdh/laravel-dompdf`) dan **Excel** (`maatwebsite/excel`).
3. **Kualitas, Seeder, Pengujian & Dokumentasi (Bagian C):**
   - Menyiapkan seeder realistis (5 kategori, 12 barang, 9 transaksi mencakup seluruh status termasuk 2 transaksi terlambat), 8 automated Feature Test (43 assertions lulus semua), contoh file ekspor PDF & Excel, serta [README.md](./README.md) lengkap beserta daftar *known issues*.

---

## 2. Tabel Bagian Tugas

| Bagian | Tugas | Link | Status | Kendala | Solusi |
| --- | --- | --- | --- | --- | --- |
| **Bagian A** | Perencanaan fitur per role, ERD 5 tabel, daftar route & halaman | [perencanaan.md](./perencanaan.md) | Selesai | Memastikan relasi antar 5 tabel tidak merusak riwayat laporan saat barang/kategori dicoba dihapus. | Menggunakan `restrictOnDelete()` pada `items.category_id` dan `loan_items.item_id`, serta validasi eksplisit di controller. |
| **Bagian B (1–6)** | Auth 2 role, CRUD kategori & barang (kode otomatis + foto), peminjaman multi-barang, approve/reject/return (`DB::transaction`), status terlambat otomatis, dashboard top 5 barang | [ItemController.php](./sipinjam/app/Http/Controllers/Admin/ItemController.php), [Admin/LoanController.php](./sipinjam/app/Http/Controllers/Admin/LoanController.php), [Borrower/LoanController.php](./sipinjam/app/Http/Controllers/Borrower/LoanController.php), [DashboardController.php](./sipinjam/app/Http/Controllers/Admin/DashboardController.php) | Selesai | Menghindari *race condition* atau stok menjadi minus ketika dua pengajuan memakai barang yang sama atau admin mengklik setujui dua kali. | Membungkus proses persetujuan & pengembalian dalam `DB::transaction()` + `lockForUpdate()` yang mengunci baris `loans` dan `items` (urut `id`) sebelum cek & ubah stok. |
| **Bagian B (7–8)** | Filter rentang tanggal laporan, ekspor PDF (`dompdf`) & Excel (`maatwebsite/excel`), validasi stok & proteksi hapus barang | [ReportController.php](./sipinjam/app/Http/Controllers/Admin/ReportController.php), [LoansReportExport.php](./sipinjam/app/Exports/LoansReportExport.php), [contoh-laporan/](./contoh-laporan/) | Selesai | `maatwebsite/excel` v3.1 tidak kompatibel dengan PHP 8.5 & Laravel 13, dan `phpspreadsheet` mensyaratkan ekstensi `ext-gd`. | Menggunakan `maatwebsite/excel:^4.0` (yang mendukung PHP 8.5 & Laravel 13) dengan tipe ketat PHP 8.5 (`Enumerable`, `mixed $row`, `?array`), serta memverifikasi output biner PDF & `.xlsx` lewat Feature Test. |
| **Bagian C & Laporan** | Seeder realistis, automated test, README + daftar known issues, laporan & slide demo | [DatabaseSeeder.php](./sipinjam/database/seeders/DatabaseSeeder.php), [SipinjamWorkflowTest.php](./sipinjam/tests/Feature/SipinjamWorkflowTest.php), [README.md](./README.md), [slide-minggu-6.html](./slide-minggu-6.html) | Selesai | Memastikan semua status (termasuk terlambat & top 5 barang) langsung terlihat saat demo tanpa input manual dari nol. | Membuat seeder dengan 9 transaksi beragam tanggal relatif (`now()->subDays(...)`) sehingga 2 transaksi selalu tampil terlambat otomatis. |

---

## 3. Tiga Hal Tersulit & Solusinya

1. **Menjaga Konsistensi Stok dengan `DB::transaction()` dan `lockForUpdate()`**
   - **Kendala:** Jika pengurangan stok dilakukan satu per satu tanpa transaksi, kegagalan di barang kedua bisa membuat stok barang pertama sudah terlanjur berkurang padahal status peminjaman belum berubah. Selain itu, peminjam bisa saja memilih barang yang sama di dua baris form berbeda untuk mengakali validasi batas stok.
   - **Solusi:** Di `Borrower\LoanController::store()`, baris dengan `item_id` yang sama digabungkan terlebih dahulu sebelum dibandingkan dengan stok. Di `Admin\LoanController::approve()` dan `returnLoan()`, seluruh pengecekan status, kunci baris (`lockForUpdate()`), dan `decrement`/`increment` stok dibungkus dalam `DB::transaction()`.
2. **Menentukan Status "Terlambat" Secara Otomatis Tanpa Cron Job**
   - **Kendala:** Jika kata `terlambat` disimpan statis di kolom database `status`, maka saat hari berganti status tidak akan berubah sendiri tanpa penjadwalan (*cron*).
   - **Solusi:** Menyimpan status transaksi inti (`menunggu`, `dipinjam`, `ditolak`, `dikembalikan`) di database, lalu menghitung keterlambatan secara dinamis lewat *accessor* (`is_overdue`, `late_days`, `display_status`) dan *query scope* (`scopeOverdue`) di model `Loan` dengan syarat `status = 'dipinjam' AND planned_return_date < today()`.
3. **Kompatibilitas Ekspor Excel (`maatwebsite/excel`) di Laravel 13 & PHP 8.5**
   - **Kendala:** Versi lama `maatwebsite/excel` 3.x belum mendukung Laravel 13 / PHP 8.5, sementara versi 4.0 mengubah *method signature* pada concern (`FromCollection`, `WithMapping`, `WithStyles`) menjadi ketat (*strict typed*).
   - **Solusi:** Menggunakan `maatwebsite/excel:^4.0` dengan return type `Enumerable` untuk `collection()`, `mixed $row` untuk `map()`, dan `?array` untuk `styles()`, lalu memvalidasi file `.xlsx` dan `.pdf` secara otomatis di `SipinjamWorkflowTest`.

---

## 4. Target Belajar Minggu 7 (JavaScript)

1. **Fundamental & JavaScript Modern (ES6+):** Menguasai `let`/`const`, arrow function, destructuring, spread/rest, array methods (`map`, `filter`, `reduce`), serta modularisasi kode.
2. **DOM Manipulation & Event Handling Interaktif:** Membuat komponen UI dinamis (pencarian/filter instan, modal konfirmasi, form dinamis, validasi interaktif) tanpa bergantung pada reload halaman.
3. **Asynchronous JavaScript (`Fetch API` & `async`/`await`):** Memahami pengambilan dan pengiriman data JSON ke backend secara asinkron serta penanganan error jaringan dengan rapi.

---

## 5. Rencana Demo 5 Menit (Review Mingguan)

- **0:00 – 0:45:** Perkenalan singkat **SIPINJAM**, struktur ERD 5 tabel di `perencanaan.md`, dan 2 role (`admin` vs `peminjam`).
- **0:45 – 1:45 (Alur Peminjam):** Login sebagai `staf@udacoding.test` -> cek katalog barang -> ajukan peminjaman **2 barang sekaligus** -> tes validasi jumlah melebihi stok (ditolak sistem) -> ubah jumlah valid -> kirim pengajuan (status `Menunggu`).
- **1:45 – 3:15 (Alur Admin: Dashboard, Setujui & Pengembalian):** Login sebagai `admin@udacoding.test` -> tunjukkan **Dashboard** (statistik, badge merah **Terlambat**, **Top 5 barang paling sering dipinjam**) -> buka pengajuan `Menunggu` -> klik **Setujui** (tunjukkan stok otomatis berkurang!) -> coba hapus barang yang sedang dipinjam (ditolak sistem!) -> klik **Catat Pengembalian** + isi kondisi barang (tunjukkan stok kembali bertambah!).
- **3:15 – 4:15 (Laporan PDF & Excel):** Buka menu **Laporan**, terapkan filter rentang tanggal & status -> klik **Ekspor PDF** dan **Ekspor Excel (.xlsx)** lalu buka hasilnya.
- **4:15 – 5:00:** Ceritakan singkat 3 kendala tersulit & solusinya, lalu tutup dengan target belajar Minggu 7 (JavaScript).

---

## 6. Checklist Output yang Dikumpulkan

- [x] Folder `minggu-6/sipinjam/` lengkap + `.env.example` (tanpa `vendor/` dan tanpa `.env`)
- [x] Dokumen `minggu-6/perencanaan.md` (fitur per role, ERD 5 tabel, daftar route & halaman)
- [x] Contoh file laporan hasil ekspor: [laporan-sipinjam-contoh.pdf](./contoh-laporan/laporan-sipinjam-contoh.pdf) & [laporan-sipinjam-contoh.xlsx](./contoh-laporan/laporan-sipinjam-contoh.xlsx)
- [x] `minggu-6/README.md` (instalasi, akun demo, penjelasan teknis, daftar known issues)
- [x] `minggu-6/laporan-minggu-6.md` & `minggu-6/slide-minggu-6.html`
- [ ] Pull Request per fitur besar di GitHub
- [ ] Video demo alur lengkap pinjam–setujui–kembali + laporan PDF & Excel (maks 3 menit)
