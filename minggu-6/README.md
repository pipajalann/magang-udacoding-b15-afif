# SIPINJAM — Sistem Peminjaman Inventaris Kantor Udacoding (Minggu 6)

**SIPINJAM** adalah aplikasi web berbasis **Laravel 13** untuk mengelola peminjaman barang/inventaris kantor Udacoding (laptop, proyektor, kamera, audio, dan aksesoris) lengkap dengan kontrol akses 2 role (`admin` dan `peminjam`), transaksi stok atomik (`DB::transaction`), deteksi keterlambatan otomatis, dashboard statistik, serta ekspor laporan ke **PDF** dan **Excel (.xlsx)**.

---

## 1. Fitur Utama

### Role Admin (`role: admin`)
- **Dashboard Admin (`/admin`):** Ringkasan total barang & unit stok, peminjaman aktif, jumlah peminjaman terlambat, pengajuan menunggu, serta **5 barang paling sering dipinjam**.
- **CRUD Kategori (`/admin/categories`):** Tambah, ubah, cari, dan hapus kategori (dilindungi agar kategori yang masih memiliki barang tidak dapat dihapus).
- **CRUD Barang (`/admin/items`):** Tambah barang dengan **kode otomatis unik (`INV-0001`, dst.)**, upload foto ke `storage/app/public/items`, edit, pencarian, filter kategori/kondisi/stok, serta proteksi **tidak bisa menghapus barang yang sedang dipinjam**.
- **Persetujuan & Pengembalian (`/admin/loans`):**
  - Setujui pengajuan (`menunggu` -> `dipinjam`) dengan `DB::transaction()` + `lockForUpdate()` yang memvalidasi ulang stok lalu mengurangi stok otomatis.
  - Tolak pengajuan (`menunggu` -> `ditolak`) beserta alasan penolakan tanpa mengubah stok.
  - Catat pengembalian (`dipinjam` -> `dikembalikan`) dengan kondisi setiap barang (`baik`, `rusak_ringan`, `rusak_berat`) lalu menambah stok kembali secara atomik.
- **Status Terlambat Otomatis:** Peminjaman aktif yang melewati `planned_return_date` otomatis menampilkan badge merah **Terlambat (+N hari)**.
- **Laporan & Ekspor (`/admin/reports`):** Filter rentang tanggal pinjam dan status, lalu ekspor ke **PDF** (`barryvdh/laravel-dompdf`) dan **Excel** (`maatwebsite/excel`).

### Role Staf / Peminjam (`role: peminjam`)
- **Katalog Barang (`/katalog`):** Pencarian & filter inventaris kantor beserta stok tersedia secara *real-time*.
- **Ajukan Peminjaman Multi-Barang (`/peminjaman/ajukan`):** Bisa memilih lebih dari satu barang beserta jumlahnya dalam satu formulir (baris barang dinamis). Validasi otomatis mencegah jumlah melebihi stok tersedia (termasuk jika barang yang sama dipilih di beberapa baris).
- **Riwayat & Status (`/peminjaman`):** Memantau seluruh status pengajuan, catatan admin, keterlambatan, dan kondisi pengembalian.

---

## 2. Akun Demo (Hasil Seeder)

Semua akun menggunakan password: **`password123`**

| Role | Nama | Email | Divisi |
| --- | --- | --- | --- |
| **Admin** | Afif Admin | `admin@udacoding.test` | Operasional & Inventaris |
| **Peminjam** | Rani Staf | `staf@udacoding.test` | Web Development |
| **Peminjam** | Budi Santoso | `budi@udacoding.test` | UI/UX Design |
| **Peminjam** | Sinta Rahmawati | `sinta@udacoding.test` | Multimedia & Event |

Data seeder otomatis membuat **5 kategori**, **12 barang kantor**, dan **9 transaksi contoh** lintas semua status (`menunggu`, `dipinjam`, **`terlambat`**, `dikembalikan`, `ditolak`) sehingga dashboard, top 5 barang, badge merah terlambat, dan laporan langsung bisa diuji.

---

## 3. Panduan Instalasi Lokal

### Prasyarat
- PHP `>= 8.3` dengan ekstensi aktif: `pdo_sqlite` (atau `pdo_mysql`), `sqlite3`, `iconv`, `mbstring`, `xml`, `zip`, `bcmath`, `intl`, dan `gd` (disarankan untuk `phpoffice/phpspreadsheet` & gambar PDF).
- Composer `>= 2.x`.

### Langkah Menjalankan
```bash
cd minggu-6/sipinjam

# 1. Install dependency PHP
composer install
# (Catatan: jika ekstensi php-gd belum terpasang di lokal, bisa sementara pakai:
#  composer install --ignore-platform-req=ext-gd)

# 2. Salin environment
cp .env.example .env

# 3. Buat file database SQLite (default sudah SQLite, tidak perlu Laragon/MySQL)
touch database/database.sqlite

# 4. Generate APP_KEY, jalankan migration + seeder, dan link storage
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link

# 5. Jalankan server lokal
php artisan serve
```

Buka **`http://127.0.0.1:8000`** di browser.

### Menjalankan Automated Test
```bash
php artisan test
```
Seluruh 8 pengujian (`SipinjamWorkflowTest` + `ExampleTest`, 43 assertions) mencakup RBAC, kode barang otomatis, validasi batas stok, `DB::transaction` persetujuan & pengembalian, proteksi hapus barang yang sedang dipinjam, status terlambat otomatis, serta verifikasi file output PDF dan Excel.

---

## 4. Penjelasan Konsep Teknis Utama

1. **Database Transaction & Pessimistic Locking (`DB::transaction` + `lockForUpdate`):**
   Pada `Admin\LoanController::approve()` dan `returnLoan()`, proses pengecekan status, penguncian baris `items` (diurutkan berdasarkan `id` untuk mencegah *deadlock*), pengurangan/penambahan stok, dan pembaruan status peminjaman dibungkus dalam satu transaksi database. Jika salah satu barang stoknya kurang, seluruh perubahan otomatis di-*rollback*.
2. **Deteksi Status Terlambat Otomatis:**
   Model `Loan` memiliki *accessor* `is_overdue`, `late_days`, `display_status`, dan `status_badge_class` serta *query scope* `scopeOverdue()`. Status `Terlambat` dihitung dinamis setiap saat (`status === 'dipinjam' && planned_return_date < today()`), sehingga tidak bergantung pada cron job manual.
3. **Contoh Hasil Ekspor:**
   - [laporan-sipinjam-contoh.pdf](./contoh-laporan/laporan-sipinjam-contoh.pdf)
   - [laporan-sipinjam-contoh.xlsx](./contoh-laporan/laporan-sipinjam-contoh.xlsx)

---

## 5. Daftar Bug / Batasan yang Diketahui (*Known Issues*)

1. **Ekstensi `ext-gd` pada PHP Linux/Arch:** `phpoffice/phpspreadsheet` v5 menandai `ext-gd` sebagai *platform requirement*. Ekspor Excel teks dan PDF tabel tetap berjalan normal, namun untuk instalasi tanpa flag `--ignore-platform-req=ext-gd` atau menyisipkan gambar ke PDF/Excel perlu memasang `php-gd` (`sudo pacman -S php-gd` dan mengaktifkan `extension=gd` di `/etc/php/php.ini`).
2. **Notifikasi Email Pengingat Keterlambatan:** Status terlambat saat ini ditampilkan otomatis di aplikasi & laporan; pengiriman email/WhatsApp pengingat otomatis belum diimplementasikan.
3. **Hapus Barang yang Memiliki Riwayat Lama:** Demi menjaga integritas laporan historis (`restrictOnDelete` pada `loan_items.item_id`), barang yang sudah pernah masuk transaksi historis tidak dihapus permanen (dapat dipertimbangkan penambahan `softDeletes` pada pengembangan berikutnya).
