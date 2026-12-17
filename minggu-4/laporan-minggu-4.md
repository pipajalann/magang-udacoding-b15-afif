# Laporan Minggu 4 - Magang Udacoding Batch 15

- **Nama:** Afif Ananda Utama
- **Divisi:** Web Development
- **Repository GitHub:** [https://github.com/pipajalann/magang-udacoding-b15-afif](https://github.com/pipajalann/magang-udacoding-b15-afif)
- **Folder Tugas Minggu 4:** `minggu-4/udacoding-academy/`

---

## 1. Ringkasan Materi Minggu 4

Pada Minggu 4, proyek **Udacoding Academy** dari Minggu 3 ditingkatkan dari data array statis menjadi aplikasi yang terhubung penuh ke database MySQL (`udacoding_academy`) menggunakan fitur inti database Laravel:

1. **Migration, Factory & Seeder (Bagian A):**
   - Merancang 6 tabel lewat Migration (`categories`, `mentors`, `courses`, `articles`, serta bonus `tags` dan pivot `course_tag`) lengkap dengan foreign key (`constrained()`, `cascadeOnDelete()`, `nullOnDelete()`), index, dan `softDeletes()`.
   - Membuat Factory dengan Faker locale `id_ID` dan Seeder yang menghasilkan 5 kategori, 6 mentor, 6 tag, 30 kelas, dan 20 artikel lewat satu perintah `php artisan migrate:fresh --seed`.
2. **Eloquent ORM, Relasi, Scope, Accessor & Optimasi N+1 (Bagian B):**
   - Mengonfigurasi `$fillable`, `$casts`, Accessor `hargaRupiah`, serta **Route Model Binding pakai `slug`** (`getRouteKeyName()`).
   - Membangun relasi `hasMany`, `belongsTo`, dan bonus `belongsToMany` (`Course <-> Tag`).
   - Menggunakan query Eloquent (`where`, `latest`, `paginate`, `withCount`, `scopePublished`, `scopeFilter`) dan mengatasi masalah **N+1 Query** dengan **Eager Loading (`with`)** yang dibuktikan lewat **Laravel Debugbar**.
3. **Panel Admin CRUD Katalog Kelas & Soft Delete (Bagian C):**
   - Membangun resource controller `Admin\CourseController` di `/admin/courses` (tabel, pencarian, filter kategori, pagination 10 data, tambah, detail, edit, soft delete).
   - Memisahkan validasi ke Form Request (`StoreCourseRequest`, `UpdateCourseRequest`), membuat slug otomatis unik (`Course::buatSlugUnik()`), upload gambar ke `storage/app/public/courses` (`php artisan storage:link`), hapus file gambar lama saat diganti, serta halaman **Sampah** (`/admin/courses/sampah`) untuk **Restore** atau hapus permanen.
   - Seluruh halaman publik (Beranda, Tentang, Program & Detail Kelas, Artikel & Detail Artikel) kini membaca langsung dari database MySQL.

---

## 2. Tabel Bagian Tugas

| Bagian | Tugas | Link | Status | Kendala | Solusi |
| --- | --- | --- | --- | --- | --- |
| **Bagian A** | Migration, Foreign Key, Index, Factory (`id_ID`), Seeder & README | [migrations/](./udacoding-academy/database/migrations/), [DatabaseSeeder.php](./udacoding-academy/database/seeders/DatabaseSeeder.php), [README.md](./README.md) | Selesai | Perlu memastikan urutan foreign key aman saat hapus mentor atau kategori agar data tidak rusak. | Memakai `cascadeOnDelete()` untuk `category_id` dan `nullable()->constrained()->nullOnDelete()` untuk `mentor_id`, serta membuat index di kolom yang sering difilter. |
| **Bagian B** | Model Eloquent, Relasi (`hasMany`, `belongsTo`, `belongsToMany`), Accessor, Scope, Route Binding `slug`, & Optimasi N+1 | [Course.php](./udacoding-academy/app/Models/Course.php), [KelasController.php](./udacoding-academy/app/Http/Controllers/KelasController.php) | Selesai | Ingin membandingkan jumlah query N+1 vs Eager Loading dengan cepat di Laravel Debugbar tanpa bolak-balik mengubah kode. | Menambahkan mode `?mode=n1` khusus perbandingan di `/kelas` sehingga perbedaan puluhan query vs beberapa query langsung terlihat di Debugbar. |
| **Bagian C** | CRUD `/admin/courses`, Form Request, Upload Storage, Soft Delete + Halaman Sampah, & Halaman Publik Baca DB | [Admin/CourseController.php](./udacoding-academy/app/Http/Controllers/Admin/CourseController.php), [web.php](./udacoding-academy/routes/web.php) | Selesai | Rute `/admin/courses/sampah` bisa bentrok dengan Route Model Binding `{course}` jika salah urutan, dan slug bisa bentrok dengan data yang di-soft-delete. | Mendaftarkan rute `/admin/courses/sampah` di atas `Route::resource`, serta memeriksa keunikan slug memakai `Course::withTrashed()` di `buatSlugUnik()`. |

---

## 3. Tiga Hal Tersulit & Solusinya

1. **Memahami Masalah N+1 Query dan Cara Mengatasinya dengan Eager Loading**
   - **Kendala:** Tanpa `with(['category', 'mentor', 'tags'])`, menampilkan 9 kelas di halaman katalog ternyata mengeksekusi puluhan query SQL berulang di belakang layar.
   - **Solusi:** Menambahkan eager loading `with()` pada query Eloquent dan `withCount('courses')` pada kategori, lalu memverifikasi penurunan jumlah query secara langsung melalui Laravel Debugbar.
2. **Menjaga Slug Tetap Unik Bersama Fitur Soft Delete**
   - **Kendala:** Ketika sebuah kelas di-soft-delete, barisnya masih ada di tabel `courses` sehingga membuat kelas baru dengan judul yang sama bisa memicu error duplicate unique key pada kolom `slug`.
   - **Solusi:** Membuat helper `Course::buatSlugUnik()` yang mengecek keunikan slug dengan `withTrashed()` dan otomatis menambahkan akhiran angka (`-2`, `-3`, dst.) jika slug sudah terpakai.
3. **Mengelola Upload Gambar di Laravel Storage & Pembersihan File Lama**
   - **Kendala:** Gambar yang di-upload ke `storage/app/public/courses` tidak langsung muncul di browser sebelum `storage:link`, dan file lama akan menumpuk jika tidak dihapus saat edit atau hapus permanen.
   - **Solusi:** Menjalankan `php artisan storage:link` dan menggunakan `Storage::disk('public')->delete($course->gambar)` saat gambar diganti di `update()` atau saat kelas dihapus permanen di `forceDelete()`.

---

## 4. Target Belajar Minggu 5

1. **Memperdalam JavaScript Modern (ES6+) & DOM Interaktif:** Menguasai manipulasi DOM, event handling, dan interaksi antarmuka dinamis di browser tanpa reload halaman.
2. **Konsumsi API dengan Fetch & Async/Await:** Mempelajari pertukaran data JSON antara frontend dan backend secara asinkron.
3. **Menyiapkan Integrasi API Laravel:** Mulai memahami bagaimana backend Laravel mengirim JSON response yang rapi untuk frontend modern.

---

## 5. Rencana Demo 5 Menit (Review Mingguan)

- **0:00 - 0:45:** Perkenalan & tunjukkan struktur database `udacoding_academy` (ERD, Migration, Factory `id_ID`, hasil `migrate:fresh --seed`).
- **0:45 - 1:45:** Demo halaman publik (`Beranda`, `Program & Kelas`, filter kategori `withCount`, detail kelas pakai `slug`) + tunjukkan **Laravel Debugbar** sebelum (`/kelas?mode=n1`) vs sesudah (`/kelas`) eager loading.
- **1:45 - 3:45:** Demo Panel Admin `/admin/courses`: pencarian & filter, pagination 10 data, Tambah kelas (tes validasi Form Request kosong -> lalu isi lengkap + upload gambar + pilih tag), Edit (ganti judul/gambar), Soft Delete -> buka halaman **Sampah** -> klik **Pulihkan (Restore)**!
- **3:45 - 5:00:** Ceritakan singkat 3 kendala utama & solusinya, lalu tutup dengan target belajar Minggu 5.

---

## 6. Checklist Output yang Dikumpulkan

- [x] Folder `minggu-4/udacoding-academy/` lengkap + `.env.example` (tanpa `vendor/` dan tanpa `.env`)
- [x] `minggu-4/README.md` (beda `migrate`, `migrate:fresh`, `migrate:rollback`, instalasi, ERD)
- [x] `minggu-4/laporan-minggu-4.md` & `minggu-4/slide-minggu-4.html`
- [ ] Gambar ERD (export dari HeidiSQL / dbdiagram.io)
- [ ] Screenshot Laravel Debugbar sebelum (`/kelas?mode=n1`) & sesudah (`/kelas`) eager loading
- [ ] Video demo CRUD lengkap (maks 2 menit)
