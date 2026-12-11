# Tugas Minggu 3 - Laravel Dasar

- **Nama:** Afif Ananda Utama
- **Divisi:** Web Development (Magang Udacoding Batch 15)
- **Proyek Laravel:** `minggu-3/latihan-laravel/` (Bagian B) dan `minggu-3/udacoding-academy/` (Bagian C) - Laravel 13 + PHP 8.3.30

---

## 1. Instalasi & Menjalankan Laravel

Proyek Laravel di folder `minggu-3/latihan-laravel/` diinstal menggunakan Composer dengan PHP 8.3.30 (Laragon):

```powershell
composer create-project laravel/laravel latihan-laravel
cd latihan-laravel
php artisan serve
```

Server lokal berjalan di `http://127.0.0.1:8000`.

---

## 2. Konsep MVC & Alur Request di Laravel

**MVC (Model - View - Controller)** adalah pola pemisahan kode agar aplikasi web yang besar tetap rapi, terstruktur, dan mudah dirawat:

- **Model (`app/Models/`):** Mengurus data dan aturan data (pada Minggu 3 data masih memakai array/class sederhana, lalu pada Minggu 4 akan terhubung ke database dengan Eloquent ORM).
- **View (`resources/views/`):** Mengurus tampilan HTML kepada pengguna menggunakan template engine **Blade** (`*.blade.php`).
- **Controller (`app/Http/Controllers/`):** Penghubung antara Route, Model, dan View. Controller menerima input request, menjalankan logika atau validasi, mengambil data dari Model/class, lalu mengirimkannya ke View.

### Alur Request (`Route -> Controller -> View`)
```text
Browser membuka URL (contoh: /peserta)
  -> public/index.php (pintu masuk aplikasi)
  -> routes/web.php (mencocokkan URL & method GET/POST)
  -> Controller (mengolah logika & mengambil data)
  -> resources/views/*.blade.php (menyusun tampilan HTML)
  -> Browser menampilkan halaman jadi
```

---

## 3. Fungsi Folder Utama di Laravel

| Folder | Fungsi |
| --- | --- |
| `app/` | Otak aplikasi Laravel. Berisi `Http/Controllers/` (pengatur request), `Models/` (pengelola data), dan class helper/service lainnya. |
| `routes/` | Peta seluruh alamat URL aplikasi. File `routes/web.php` dipakai untuk halaman web biasa (mendukung session & proteksi CSRF). |
| `resources/views/` | Menyimpan file tampilan HTML menggunakan **Blade** (`*.blade.php`). |
| `public/` | Satu-satunya folder yang boleh diakses langsung oleh browser (Document Root). Berisi `index.php` serta file publik seperti gambar, CSS, dan JS. |
| `config/` | Berisi seluruh file pengaturan aplikasi (`app.php`, `database.php`, `session.php`, dll.) yang mengambil nilai dari `.env`. |
| `database/` | Menyimpan `migrations/` (cetakan struktur tabel lewat kode PHP), `seeders/` (pengisi data awal), dan `factories/` (pembuat data dummy). |
| `storage/` | Penyimpanan internal yang ditulis Laravel saat berjalan: log error (`storage/logs/`), cache Blade, session, dan file upload (`storage/app/public/`). |

---

## 4. Fungsi File `.env` & Kenapa Tidak Boleh di-Push ke GitHub

File **`.env`** (*Environment*) digunakan untuk menyimpan konfigurasi sensitif dan pengaturan yang berbeda di setiap komputer, seperti:
- `APP_KEY` (kunci enkripsi session & cookie Laravel)
- `APP_DEBUG` (menampilkan detail error saat development)
- Konfigurasi database (`DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
- Kunci API layanan pihak ketiga (email SMTP, payment gateway, dsb.)

**Alasan `.env` tidak boleh di-push ke GitHub:**
1. **Keamanan:** Repository GitHub bisa diakses publik. Jika `.env` ikut ter-upload, password database, `APP_KEY`, dan API key dapat bocor dan disalahgunakan.
2. **Perbedaan lingkungan tiap komputer:** Setting database di laptop lokal berbeda dengan laptop teman satu tim atau server produksi.

Sebagai gantinya, `.env` sudah otomatis diabaikan di `.gitignore`, dan yang dibagikan ke GitHub hanyalah file template **`.env.example`** tanpa nilai rahasia.

---

## 5. Sepuluh Perintah `php artisan` yang Dipakai

1. `php artisan serve` — Menjalankan server development lokal Laravel di `http://127.0.0.1:8000`.
2. `php artisan --version` — Mengecek versi Laravel yang terpasang pada proyek.
3. `php artisan package:discover` — Mendeteksi dan mendaftarkan ulang seluruh package Laravel di `bootstrap/cache`.
4. `php artisan key:generate` — Membuat kunci enkripsi acak `APP_KEY` pada file `.env`.
5. `php artisan route:list` — Menampilkan seluruh daftar URL route, HTTP method, nama route, dan controller tujuannya.
6. `php artisan make:controller NamaController` — Membuat file Controller baru otomatis di `app/Http/Controllers/`.
7. `php artisan make:model NamaModel` — Membuat file Model baru di `app/Models/`.
8. `php artisan make:view nama-view` — Membuat file Blade View baru di `resources/views/`.
9. `php artisan config:clear` — Menghapus cache konfigurasi setelah mengubah `.env` atau file di `config/`.
10. `php artisan optimize:clear` — Membersihkan semua cache Laravel sekaligus (config, route, view, dan event).
