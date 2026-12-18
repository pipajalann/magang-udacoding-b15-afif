# Laporan Minggu 2 - Magang Udacoding Batch 15

- **Nama:** Afif Ananda Utama
- **Divisi:** Web Development
- **Repository GitHub:** [https://github.com/pipajalann/magang-udacoding-b15-afif](https://github.com/pipajalann/magang-udacoding-b15-afif)
- **Folder Tugas Minggu 2:** `minggu-2/` (`oop-php/` dan `crud-peserta/`)

---

## 1. Ringkasan Materi Minggu 2

Pada Minggu 2, pembelajaran difokuskan pada dua fondasi wajib sebelum masuk ke framework **Laravel** di Minggu 3:

1. **OOP PHP Dasar & Composer Autoload (Bagian A):**
   - Memahami konsep *Object-Oriented Programming*: `class`, `object`, `property`, `method`, dan `constructor` (`__construct`).
   - Mengatur hak akses data dengan visibility (`public`, `protected`, `private`) serta enkapsulasi melalui **Getter & Setter** dengan validasi.
   - Menerapkan **Inheritance** dan **Method Overriding** (`Peserta` -> `PesertaWeb`, `PesertaUIUX`, `PesertaAI`), `static` property/method & konstanta class (`const`), serta `abstract class` dan `interface`.
   - Menggunakan **Namespace PSR-4** dan **Composer Autoload** (`composer.json` + `composer dump-autoload`) agar class dimuat otomatis melalui `vendor/autoload.php`.
2. **Aplikasi CRUD PHP Native + MySQL (Bagian B):**
   - Merancang database relasional `db_magang` dengan 3 tabel (`divisi`, `peserta` dengan relasi `divisi_id`, dan `users`) lalu mengekspornya ke `db_magang.sql`.
   - Menghubungkan PHP ke MySQL menggunakan **PDO** (`config/database.php`) dan membungkus seluruh query SQL ke dalam class OOP (`PesertaRepository`).
   - Membangun fitur CRUD lengkap: daftar peserta (`JOIN divisi`), tambah peserta + validasi (wajib diisi, format email, email unik), upload foto aman (JPG/PNG, maks 1 MB, nama acak), edit, detail, hapus dengan konfirmasi, pencarian nama/kampus, filter per divisi, serta pagination 5 data per halaman.
   - Menerapkan autentikasi admin (`password_hash()`, `password_verify()`, `$_SESSION`) dan keamanan wajib: **Prepared Statement** (anti SQL Injection), **`htmlspecialchars()`** (anti XSS), serta hapus lewat **POST + CSRF Token**.

---

## 2. Tabel Bagian Tugas

| Bagian | Tugas | Link | Status | Kendala | Solusi |
| --- | --- | --- | --- | --- | --- |
| **Bagian A** | 6 Latihan OOP PHP Dasar + Namespace & Composer Autoload | [minggu-2/oop-php/](./oop-php/index.php), [composer.json](./oop-php/composer.json) | Selesai | Perintah `composer` belum terdaftar di PATH Windows saat menjalankan `composer dump-autoload`. | Menjalankan `composer.phar` bawaan Laragon lewat `php.exe` (PHP 8.3.30) dan memahami cara mendaftarkan Laragon ke PATH. |
| **Bagian B** | Aplikasi CRUD Data Peserta Magang (PHP PDO + MySQL + Login) | [minggu-2/crud-peserta/](./crud-peserta/index.php), [db_magang.sql](./crud-peserta/db_magang.sql) | Selesai | Saat membuka via virtual host `minggu-2.test`, CSS dari `minggu-1/` tidak terbaca (404), dan dropdown `<select>` sempat menampilkan dua panah. | Memahami batas Document Root `.test` vs `localhost`, membuka lewat `http://localhost/minggu-2/crud-peserta/`, serta memperbaiki CSS dropdown memakai `@supports (appearance: base-select)`. |
| **Bagian Terakhir** | Dokumentasi, Laporan Minggu 2 & Slide Demo 5 Menit | [README.md](./README.md), [slide-minggu-2.html](./slide-minggu-2.html) | Selesai | Merangkum banyak materi (OOP, PDO, CRUD, Auth, Keamanan) ke dalam demo 5 menit yang padat dan jelas. | Membuat slide HTML ringkas 6 halaman dan menyusun alur live demo yang fokus pada fitur inti & bukti keamanan. |

---

## 3. Tiga Hal Tersulit & Solusinya

1. **Memahami Keterkaitan Namespace, PSR-4, dan Composer Autoload**
   - **Kendala:** Awalnya membingungkan bagaimana `vendor/autoload.php` bisa menemukan file class tanpa `require` manual satu per satu, ditambah kendala `composer` belum masuk ke PATH Windows.
   - **Solusi:** Mempelajari pemetaan `"App\\": "src/"` di `composer.json` sebagai peta folder, lalu menjalankan `composer dump-autoload` lewat PHP Laragon hingga `06-namespace-autoload.php` berjalan mulus.
2. **Menyatukan Pencarian, Filter Divisi, dan Pagination dengan Prepared Statement**
   - **Kendala:** Query SQL menjadi lebih kompleks karena harus menggabungkan `INNER JOIN`, kondisi `WHERE` dinamis (`LIKE` untuk nama/kampus dan `divisi_id`), serta `LIMIT`/`OFFSET` tanpa membuka celah SQL Injection.
   - **Solusi:** Membungkus logika query ke dalam method `ambilDaftar()` dan `hitungTotal()` di `PesertaRepository` dengan binding parameter PDO terpisah (`bindValue` tipe `PDO::PARAM_INT` untuk `LIMIT` dan `OFFSET`).
3. **Menjaga Keamanan Upload Foto, Autentikasi, dan Penghapusan Data**
   - **Kendala:** Memastikan file yang diunggah benar-benar gambar JPG/PNG (<= 1 MB) dengan nama unik, halaman CRUD tidak bisa diakses sebelum login, dan aksi hapus tidak rentan CSRF atau link GET.
   - **Solusi:** Menggunakan `finfo(FILEINFO_MIME_TYPE)` untuk validasi MIME asli + `random_bytes()` untuk nama file acak, `Auth::wajibLogin()` + `password_verify()` untuk proteksi halaman, serta form POST + `Auth::cekCsrf()` pada fitur hapus dan logout.

---

## 4. Target Minggu 3 (Laravel)

1. **Setup & Struktur Proyek Laravel:** Menginstal proyek Laravel memakai Composer di Laragon dan memahami struktur folder (`routes/web.php`, `app/Models`, `app/Http/Controllers`, `resources/views`).
2. **Transisi dari PHP Native ke MVC & Blade:** Menerapkan konsep OOP/Repository dan template `header/footer` yang sudah dipelajari ke dalam **Controller**, **Model**, dan **Blade Layout** (`@extends`, `@section`).
3. **Migration, Eloquent ORM & Autentikasi:** Membangun aplikasi CRUD relasional menggunakan Migration, Eloquent ORM, Form Request Validation, serta proteksi `@csrf` dan `{{ ... }}` bawaan Laravel.

---

## 5. Daftar Output yang Dikumpulkan

- **Link Repo GitHub (Folder Minggu 2):** `https://github.com/pipajalann/magang-udacoding-b15-afif/tree/main/minggu-2`
- **Database Export:** `minggu-2/crud-peserta/db_magang.sql`
- **Dokumentasi Instalasi, ERD & Akun Demo:** `minggu-2/README.md`
- **Laporan Minggu 2:** `minggu-2/laporan-minggu-2.md`
- **Slide Presentasi Singkat:** `minggu-2/slide-minggu-2.html`
- **Video Demo Semua Fitur CRUD (maks 2 menit):** *(lampirkan link / file rekaman saat pengumpulan)*
