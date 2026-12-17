# Tugas Minggu 4 - Laravel Database, Migration, Eloquent ORM & Admin CRUD

- **Nama:** Afif Ananda Utama
- **Divisi:** Web Development (Magang Udacoding Batch 15)
- **Proyek:** `minggu-4/udacoding-academy/` (lanjutan Website Profil Udacoding Academy dari Minggu 3, kini terhubung penuh ke MySQL dengan Eloquent ORM)

---

## 1. Perbedaan `migrate`, `migrate:fresh`, dan `migrate:rollback`

| Perintah | Cara Kerja | Kapan Dipakai? |
| --- | --- | --- |
| `php artisan migrate` | Menjalankan file migration baru yang **belum pernah dijalankan** saja (tidak menghapus data lama). | Saat baru menambah tabel atau kolom baru agar data yang sudah ada tetap aman. |
| `php artisan migrate:rollback` | **Membatalkan 1 batch migration terakhir** dengan menjalankan method `down()` pada file migration tersebut. | Saat baru saja menjalankan `migrate` lalu sadar ada salah nama kolom/tipe data pada batch terakhir. |
| `php artisan migrate:fresh` | **Menghapus SEMUA tabel** di database sampai bersih, lalu menjalankan ulang seluruh migration dari awal (sering digabung dengan `--seed`). | Saat development lokal ingin mereset ulang seluruh tabel & isi data contoh (`php artisan migrate:fresh --seed`). **Jangan pernah dijalankan di server produksi!** |

---

## 2. Cara Instalasi & Menjalankan di Localhost (Laragon)

1. **Nyalakan MySQL di Laragon**, lalu buat database kosong bernama `udacoding_academy`:
   ```powershell
   C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS udacoding_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
2. **Masuk ke folder proyek & siapkan `.env` dari `.env.example`:**
   ```powershell
   cd C:\Users\pc\Documents\Magang\minggu-4\udacoding-academy
   Copy-Item .env.example .env
   php artisan key:generate
   ```
   *(Pastikan di `.env` sudah terisi `DB_CONNECTION=mysql` dan `DB_DATABASE=udacoding_academy`; sesuaikan `DB_USERNAME`/`DB_PASSWORD` jika berbeda dari default Laragon).*
3. **Jalankan Migration + Seeder (5 kategori, 6 mentor, 6 tag, 30 kelas, 20 artikel):**
   ```powershell
   php artisan migrate:fresh --seed
   ```
4. **Buat symbolic link storage agar gambar yang di-upload tampil di browser:**
   ```powershell
   php artisan storage:link
   ```
5. **Pasang Laravel Debugbar (khusus development, untuk bukti perbandingan N+1 vs Eager Loading):**
   ```powershell
   composer require barryvdh/laravel-debugbar --dev
   ```
6. **Jalankan server Laravel:**
   ```powershell
   php artisan serve
   ```
   Buka di browser:
   - Halaman Publik: `http://127.0.0.1:8000`
   - Katalog Kelas (Eager Loading): `http://127.0.0.1:8000/kelas`
   - Demo N+1 Query (untuk screenshot Debugbar SEBELUM eager loading): `http://127.0.0.1:8000/kelas?mode=n1`
   - Panel Admin CRUD Katalog Kelas: `http://127.0.0.1:8000/admin/courses`
   - Halaman Sampah (Soft Delete): `http://127.0.0.1:8000/admin/courses/sampah`

---

## 3. ERD Sederhana (`udacoding_academy`)

```text
+-------------------+          +------------------------------------------+          +------------------+
|    categories     | 1      N |                 courses                  | N      1 |     mentors      |
+-------------------+----------+------------------------------------------+----------+------------------+
| PK id             |          | PK id                                    |          | PK id            |
|    nama           |          | FK category_id (cascadeOnDelete)         |          |    nama          |
| UQ slug           |          | FK mentor_id (nullable, nullOnDelete)    |          |    spesialisasi  |
|    deskripsi      |          |    judul                                 |          | UQ email         |
+-------------------+          | UQ slug                                  |          |    bio           |
                               |    harga (INT)                           |          +------------------+
                               |    level                                 |
+-------------------+          |    deskripsi                             |          +------------------+
|       tags        |          |    gambar (nullable)                     |          |      users       |
+-------------------+          |    is_published (BOOL)                   |          +------------------+
| PK id             |          |    deleted_at (SoftDeletes)              |          | PK id            |
| UQ nama           |          +--------------------+---------------------+          |    name          |
| UQ slug           |                               | N                              | UQ email         |
+---------+---------+                               |                                +--------+---------+
          | N                                       |                                         | 1
          |       +-------------------+             |                                         |
          +-------+    course_tag     +-------------+                                         | N
                  +-------------------+                                              +--------+---------+
                  | PK,FK course_id   |                                              |     articles     |
                  | PK,FK tag_id      |                                              +------------------+
                  +-------------------+                                              | PK id            |
                                                                                     | FK user_id       |
                                                                                     |    judul         |
                                                                                     | UQ slug          |
                                                                                     |    isi           |
                                                                                     |    published_at  |
                                                                                     +------------------+
```

---

## 4. Cara Screenshot Laravel Debugbar (Sebelum & Sesudah Eager Loading)

1. Pastikan `APP_DEBUG=true` di `.env` dan `barryvdh/laravel-debugbar` sudah terpasang.
2. **Screenshot SEBELUM (N+1 Query):** buka `http://127.0.0.1:8000/kelas?mode=n1` -> klik tab **Queries** di bar bawah Debugbar (terlihat ~30+ query berulang karena lazy loading `category`, `mentor`, dan `tags` di tiap kartu kelas).
3. **Screenshot SESUDAH (Eager Loading):** buka `http://127.0.0.1:8000/kelas` -> klik tab **Queries** di Debugbar (jumlah query turun drastis menjadi hanya ~6 query karena menggunakan `Course::with(['category', 'mentor', 'tags'])`).
