# Tugas Minggu 2 - OOP PHP & Aplikasi CRUD Data Peserta Magang

Folder ini berisi hasil pengerjaan Tugas Minggu 2 Divisi Web Development (Magang Udacoding Batch 15):
- `oop-php/` — 6 latihan dasar OOP PHP + Namespace & Composer PSR-4 Autoload.
- `crud-peserta/` — Aplikasi CRUD **Data Peserta Magang** menggunakan PHP Native (PDO), MySQL, Login Admin, dan proteksi keamanan dasar.
- `laporan-minggu-2.md` — Laporan progres Minggu 2.
- `slide-minggu-2.html` — Slide HTML sederhana untuk presentasi review 5 menit.

---

## 1. Cara Instalasi & Menjalankan di Localhost (Laragon)

1. **Clone repository** atau pastikan folder `Magang` sudah tersedia di komputer.
2. **Atur Document Root Laragon** ke folder root repository (`C:\Users\pc\Documents\Magang`), lalu klik **Start All** (pastikan **Apache** dan **MySQL** berjalan).
3. **Generate Composer Autoload untuk Bagian A (`oop-php`):**
   ```powershell
   cd minggu-2/oop-php
   composer dump-autoload
   ```
   *(Jika `composer` belum ada di PATH, gunakan PHP & `composer.phar` bawaan Laragon).*
4. **Import Database `db_magang.sql` untuk Bagian B (`crud-peserta`):**
   - **Melalui HeidiSQL / phpMyAdmin:** Buka HeidiSQL dari Laragon, pilih **File -> Load SQL file...**, pilih `minggu-2/crud-peserta/db_magang.sql`, lalu jalankan (**F9**).
   - **Atau melalui PowerShell:**
     ```powershell
     Get-Content minggu-2\crud-peserta\db_magang.sql | C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root
     ```
5. **Sesuaikan konfigurasi database** di `minggu-2/crud-peserta/config/database.php` jika password MySQL bukan kosong (default Laragon: user `root`, password `""`).
6. **Akses di browser:**
   - Bagian A (OOP PHP): `http://localhost/minggu-2/oop-php/`
   - Bagian B (CRUD Peserta): `http://localhost/minggu-2/crud-peserta/`
   - Slide Presentasi: buka `minggu-2/slide-minggu-2.html` di browser.

---

## 2. Akun Login Demo (Admin)

- **URL Login:** `http://localhost/minggu-2/crud-peserta/login.php`
- **Username:** `admin`
- **Password:** `admin123` *(tersimpan dalam bentuk bcrypt hash menggunakan `password_hash()` di tabel `users`)*

---

## 3. ERD Sederhana (`db_magang`)

```text
+--------------------+          +-----------------------------------+
|      divisi        |          |              peserta              |
+--------------------+          +-----------------------------------+
| PK id (INT)        | 1      N | PK id (INT)                       |
|    nama_divisi     +----------+    nama (VARCHAR 120)             |
+--------------------+          | UQ email (VARCHAR 150)            |
                                |    no_hp (VARCHAR 25)             |
                                |    kampus (VARCHAR 150)           |
+--------------------+          | FK divisi_id (INT -> divisi.id)   |
|       users        |          |    foto (VARCHAR 255, NULL)       |
+--------------------+          |    status (Aktif / Cuti / Selesai)|
| PK id (INT)        |          |    created_at (TIMESTAMP)         |
| UQ username        |          +-----------------------------------+
|    password (hash) |
+--------------------+
```

- Relasi **One-to-Many (1:N)**: Satu `divisi` dapat memiliki banyak `peserta` melalui foreign key `peserta.divisi_id -> divisi.id`.
- Tabel `users` berdiri terpisah untuk menyimpan kredensial login admin.

---

## 4. Ringkasan Keamanan yang Diterapkan

- **Anti SQL Injection:** Seluruh query dengan input pengguna menggunakan **PDO Prepared Statement** (`PesertaRepository` dan `Auth`).
- **Anti XSS:** Seluruh output data pengguna di-escape dengan `htmlspecialchars($teks, ENT_QUOTES, 'UTF-8')` melalui `Helpers::e()`.
- **Proteksi Autentikasi:** Password di-hash dengan `password_hash()` (bcrypt) dan diverifikasi dengan `password_verify()`, serta setiap halaman CRUD dijaga `Auth::wajibLogin()`.
- **Anti CSRF & Hapus Aman:** Aksi hapus dan logout hanya menerima method **POST** yang disertai verifikasi **CSRF Token** dari `$_SESSION`.
- **Upload Aman:** Validasi tipe MIME asli file (`finfo`) hanya untuk JPG/PNG, batas ukuran maks 1 MB, dan nama file diacak menggunakan `random_bytes()`.
