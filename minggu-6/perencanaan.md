# Perencanaan Aplikasi SIPINJAM (Minggu 6)

**SIPINJAM** adalah Sistem Peminjaman Barang / Inventaris Kantor **Udacoding** (laptop, proyektor, kamera, audio, aksesoris, dll.) berbasis **Laravel** dengan kontrol akses berbasis peran (*Role-Based Access Control*), transaksi stok aman (*database transaction*), deteksi keterlambatan otomatis, serta pelaporan ekspor **PDF** dan **Excel**.

---

## 1. Daftar Kebutuhan Fitur per Role

### A. Publik / Tamu (Belum Login)
- Mengakses halaman login (`/login`) dan registrasi akun staf/peminjam baru (`/register`).
- Mendapatkan perlindungan *rate limiting* (maksimal 5 kali percobaan gagal per menit) pada form login.

### B. Staf / Peminjam (`role: peminjam`)
1. **Autentikasi & Akun:** Register akun peminjam, login, logout.
2. **Katalog Barang (`/katalog`):**
   - Melihat daftar inventaris kantor beserta foto, kode barang, kategori, kondisi, dan stok tersedia secara *real-time*.
   - Mencari barang berdasarkan nama/kode dan memfilter berdasarkan kategori.
3. **Ajukan Peminjaman (`/peminjaman/ajukan`):**
   - Memilih **beberapa barang sekaligus** dalam satu pengajuan beserta jumlah masing-masing barang (bisa tambah/hapus baris barang secara dinamis).
   - Mengisi tanggal pinjam, tanggal rencana kembali, dan keperluan peminjaman.
   - Validasi otomatis: jumlah pinjam per barang tidak boleh melebihi stok tersedia, dan tanggal rencana kembali tidak boleh lebih awal dari tanggal pinjam.
4. **Status & Riwayat Peminjaman (`/peminjaman` & `/peminjaman/{loan}`):**
   - Melihat daftar seluruh pengajuan dan riwayat peminjaman milik sendiri.
   - Melihat status pengajuan (`Menunggu`, `Dipinjam`, **`Terlambat`** dengan badge merah jika lewat rencana kembali, `Dikembalikan`, `Ditolak`).
   - Melihat detail daftar barang yang dipinjam, catatan persetujuan/penolakan admin, serta kondisi barang saat dikembalikan.

### C. Admin Inventaris (`role: admin`)
1. **Dashboard Admin (`/admin`):**
   - Ringkasan statistik: jumlah jenis barang (beserta total unit stok), jumlah peminjaman sedang aktif dipinjam, jumlah peminjaman **terlambat** (sorotan merah), dan jumlah pengajuan menunggu persetujuan.
   - Daftar **5 barang paling sering dipinjam** beserta total frekuensi dan total unit yang dipinjam.
   - Daftar singkat pengajuan terbaru yang menunggu persetujuan dan peminjaman terlambat agar bisa langsung ditindaklanjuti.
2. **Manajemen Kategori (`/admin/categories`):**
   - CRUD kategori inventaris (tambah, lihat dengan jumlah barang, edit, hapus).
   - Validasi proteksi: tidak bisa menghapus kategori yang masih memiliki barang.
3. **Manajemen Barang (`/admin/items`):**
   - CRUD barang inventaris dengan **kode barang otomatis unik** (format `INV-0001`, `INV-0002`, dst.), kategori, kondisi (`baik`, `rusak_ringan`, `rusak_berat`), stok, deskripsi, dan upload foto ke `storage/app/public/items`.
   - Pencarian berdasarkan nama/kode barang serta filter berdasarkan kategori, kondisi, dan status ketersediaan stok.
   - Validasi proteksi: **tidak bisa menghapus barang yang sedang dipinjam** (ada di transaksi berstatus `dipinjam`).
4. **Kelola Pengajuan & Pengembalian (`/admin/loans`):**
   - Melihat semua peminjaman dengan filter status (`semua`, `menunggu`, `dipinjam`, `terlambat`, `dikembalikan`, `ditolak`) dan pencarian.
   - **Setujui pengajuan** (`menunggu` -> `dipinjam`): berjalan dalam `DB::transaction()` dengan `lockForUpdate()`, memvalidasi ulang stok setiap barang, lalu mengurangi stok barang secara atomik.
   - **Tolak pengajuan** (`menunggu` -> `ditolak`): mencatat alasan penolakan tanpa mengubah stok.
   - **Catat pengembalian** (`dipinjam` -> `dikembalikan`): berjalan dalam `DB::transaction()`, mencatat tanggal kembali, kondisi masing-masing barang saat kembali (`baik`, `rusak_ringan`, `rusak_berat`), catatan pengembalian, serta **menambah kembali stok barang**.
5. **Status Terlambat Otomatis:**
   - Sistem secara otomatis mendeteksi transaksi dengan status `dipinjam` yang melewati `planned_return_date` (`today() > planned_return_date`) dan menandainya dengan badge merah **Terlambat (+N hari)** di seluruh tampilan & laporan.
6. **Laporan & Ekspor (`/admin/reports`):**
   - Menampilkan laporan peminjaman dengan **filter rentang tanggal** (`start_date` s.d. `end_date`) dan filter status.
   - Ekspor hasil laporan terfilter ke **PDF** (`barryvdh/laravel-dompdf`) dan **Excel (.xlsx)** (`maatwebsite/excel`).

---

## 2. Entity Relationship Diagram (ERD) — 5 Tabel Inti

```mermaid
erDiagram
    users ||--o{ loans : "mengajukan (user_id)"
    users ||--o{ loans : "menyetujui (approved_by)"
    categories ||--o{ items : "memiliki"
    loans ||--|{ loan_items : "berisi"
    items ||--o{ loan_items : "dipinjam_dalam"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin | peminjam"
        string department "nullable"
        string phone "nullable"
        boolean is_active "default true"
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        string name
        string slug UK
        text description "nullable"
        timestamp created_at
        timestamp updated_at
    }

    items {
        bigint id PK
        bigint category_id FK
        string code UK "otomatis: INV-0001"
        string name
        enum condition "baik | rusak_ringan | rusak_berat"
        unsignedInteger stock "default 0"
        text description "nullable"
        string photo "nullable"
        timestamp created_at
        timestamp updated_at
    }

    loans {
        bigint id PK
        string loan_code UK "otomatis: PJM-202612-0001"
        bigint user_id FK
        bigint approved_by FK "nullable"
        date loan_date
        date planned_return_date
        date returned_at "nullable"
        enum status "menunggu | dipinjam | ditolak | dikembalikan"
        text purpose
        text admin_note "nullable"
        text return_note "nullable"
        timestamp created_at
        timestamp updated_at
    }

    loan_items {
        bigint id PK
        bigint loan_id FK
        bigint item_id FK
        unsignedInteger quantity
        enum return_condition "nullable: baik | rusak_ringan | rusak_berat"
        timestamp created_at
        timestamp updated_at
    }
```

### Penjelasan Relasi & Aturan Integritas
| Tabel | Relasi | Keterangan |
| --- | --- | --- |
| `categories` -> `items` | One-to-Many (`hasMany` / `belongsTo`) | Satu kategori memiliki banyak barang; penghapusan kategori ditolak jika masih ada barang (`restrictOnDelete`). |
| `users` -> `loans` | One-to-Many (`hasMany` / `belongsTo`) | Satu user peminjam dapat mengajukan banyak peminjaman (`user_id`); satu admin dapat menyetujui banyak peminjaman (`approved_by`, nullable `nullOnDelete`). |
| `loans` -> `loan_items` | One-to-Many (`hasMany` / `belongsTo`) | Satu transaksi peminjaman memiliki 1 atau lebih baris detail barang (`cascadeOnDelete`). |
| `items` -> `loan_items` | One-to-Many (`hasMany` / `belongsTo`) | Satu barang dapat muncul di banyak riwayat peminjaman; barang yang sedang berada di peminjaman berstatus `dipinjam` dilarang dihapus. |

---

## 3. Daftar Route & Halaman

### A. Autentikasi & Redirect Awal
| Method | URI | Route Name | Middleware | Keterangan |
| --- | --- | --- | --- | --- |
| GET | `/` | `home` | - | Arahkan ke `/admin` (admin), `/katalog` (peminjam), atau `/login` (tamu) |
| GET | `/login` | `login` | `guest` | Halaman form login |
| POST | `/login` | `login.post` | `guest` | Proses login dengan rate limiting |
| GET | `/register` | `register` | `guest` | Halaman registrasi akun peminjam baru |
| POST | `/register` | `register.post` | `guest` | Simpan akun peminjam baru & auto-login |
| POST | `/logout` | `logout` | `auth` | Keluar dari sesi & invalidate session |

### B. Panel Staf / Peminjam (`middleware: auth, role:peminjam`)
| Method | URI | Route Name | Keterangan |
| --- | --- | --- | --- |
| GET | `/katalog` | `borrower.catalog` | Daftar inventaris tersedia + pencarian & filter kategori |
| GET | `/peminjaman` | `borrower.loans.index` | Riwayat & status pengajuan peminjaman milik sendiri |
| GET | `/peminjaman/ajukan` | `borrower.loans.create` | Form pengajuan peminjaman multi-barang + jumlah |
| POST | `/peminjaman` | `borrower.loans.store` | Simpan pengajuan peminjaman dengan validasi stok |
| GET | `/peminjaman/{loan}` | `borrower.loans.show` | Detail satu transaksi peminjaman milik sendiri |

### C. Panel Admin (`middleware: auth, role:admin`, prefix `/admin`)
| Method | URI | Route Name | Keterangan |
| --- | --- | --- | --- |
| GET | `/admin` | `admin.dashboard` | Dashboard statistik & top 5 barang paling sering dipinjam |
| GET | `/admin/categories` | `admin.categories.index` | Daftar kategori inventaris |
| GET | `/admin/categories/create` | `admin.categories.create` | Form tambah kategori |
| POST | `/admin/categories` | `admin.categories.store` | Simpan kategori baru |
| GET | `/admin/categories/{category}/edit` | `admin.categories.edit` | Form edit kategori |
| PUT | `/admin/categories/{category}` | `admin.categories.update` | Update kategori |
| DELETE | `/admin/categories/{category}` | `admin.categories.destroy` | Hapus kategori (jika kosong) |
| GET | `/admin/items` | `admin.items.index` | Daftar barang + pencarian & filter kategori/kondisi/stok |
| GET | `/admin/items/create` | `admin.items.create` | Form tambah barang (kode otomatis, upload foto) |
| POST | `/admin/items` | `admin.items.store` | Simpan barang baru |
| GET | `/admin/items/{item}` | `admin.items.show` | Detail barang & riwayat peminjamannya |
| GET | `/admin/items/{item}/edit` | `admin.items.edit` | Form edit barang |
| PUT | `/admin/items/{item}` | `admin.items.update` | Update barang & ganti foto lama |
| DELETE | `/admin/items/{item}` | `admin.items.destroy` | Hapus barang (ditolak jika sedang dipinjam) |
| GET | `/admin/loans` | `admin.loans.index` | Daftar semua pengajuan & peminjaman + filter status |
| GET | `/admin/loans/{loan}` | `admin.loans.show` | Detail peminjaman + aksi Setujui / Tolak / Kembalikan |
| POST | `/admin/loans/{loan}/approve` | `admin.loans.approve` | Setujui pengajuan & kurangi stok (`DB::transaction`) |
| POST | `/admin/loans/{loan}/reject` | `admin.loans.reject` | Tolak pengajuan + simpan alasan |
| POST | `/admin/loans/{loan}/return` | `admin.loans.return` | Catat pengembalian, kondisi barang & tambah stok (`DB::transaction`) |
| GET | `/admin/reports` | `admin.reports.index` | Halaman laporan dengan filter rentang tanggal & status |
| GET | `/admin/reports/pdf` | `admin.reports.pdf` | Unduh laporan terfilter format **PDF** (`dompdf`) |
| GET | `/admin/reports/excel` | `admin.reports.excel` | Unduh laporan terfilter format **Excel (.xlsx)** (`maatwebsite/excel`) |
