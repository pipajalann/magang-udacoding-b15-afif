# Laporan Minggu 5 - Magang Udacoding Batch 15

- **Nama:** Afif Ananda Utama
- **Divisi:** Web Development
- **Repository GitHub:** [https://github.com/pipajalann/magang-udacoding-b15-afif](https://github.com/pipajalann/magang-udacoding-b15-afif)
- **Folder Tugas Minggu 5:** `minggu-5/udacoding-academy/`

---

## 1. Ringkasan Materi Minggu 5

Pada Minggu 5, proyek **Udacoding Academy** dari Minggu 4 ditingkatkan dari aplikasi terbuka menjadi aplikasi web yang aman dengan sistem autentikasi penuh, otorisasi berbasis peran (*Role-Based Access Control*), dan panel kerja terpisah untuk 3 peran (`admin`, `mentor`, `peserta`):

1. **Autentikasi & Manajemen Akun (Bagian A):**
   - Membangun alur autentikasi lengkap berbasis Blade: Register, Login, Logout, Lupa Password & Reset Password (email tercatat ke `storage/logs/laravel.log` atau SMTP Mailpit/Mailtrap), Verifikasi Email (`MustVerifyEmail`), serta Edit Profil dan Ganti Password.
   - Menambahkan kolom `role` (`admin`, `mentor`, `peserta`), `is_active`, dan relasi opsional `mentor_id` pada tabel `users` lewat migration baru, lalu menyiapkan akun demo tiap role di `DatabaseSeeder`.
   - Mendokumentasikan cara kerja Session Laravel, Hashing Password (`bcrypt`), dan proteksi CSRF pada `minggu-5/README.md`.
2. **Otorisasi Berlapis (Bagian B):**
   - Membuat middleware kustom `role` (`RoleMiddleware`) dan mendaftarkannya di `bootstrap/app.php` untuk melindungi rute `/admin` (`role:admin`), `/mentor` (`role:mentor,admin`), dan `/kelas-saya` (`role:peserta`).
   - Membuat `CoursePolicy` dan `ArticlePolicy` serta Gate (`access-admin`, `access-mentor`, `enroll-course`) di `AppServiceProvider`, lalu menerapkan directive `@can` di Blade untuk menyembunyikan menu dan tombol yang tidak sesuai hak akses.
   - Menyediakan halaman **403 Akses Ditolak** kustom (`resources/views/errors/403.blade.php`).
3. **Fitur Panel & Keamanan Tambahan (Bagian C):**
   - **Dashboard Admin (`/admin`)**: widget ringkasan jumlah kelas, mentor, peserta, artikel, serta daftar pendaftaran kelas terbaru.
   - **Manajemen User (`/admin/users`)**: daftar akun dengan pencarian/filter role, ubah role user, dan aktifkan/nonaktifkan akun (dengan pengaman agar admin tidak menonaktifkan dirinya sendiri).
   - **Panel Mentor (`/mentor/articles` & `/mentor/courses`)**: CRUD artikel milik sendiri dengan upload gambar sampul (validasi `mimes`, maks 2 MB, nama file acak, hapus gambar lama) serta edit kelas milik sendiri.
   - **Panel Peserta (`/kelas-saya`)**: tabel pivot `enrollments` agar peserta dapat mendaftar kelas di halaman detail kelas dan melihat atau membatalkan kelas yang diikuti.
   - **Rate Limiting Login**: pembatasan 5 kali salah password per menit dengan pesan error ramah berisi sisa waktu tunggu.

---

## 2. Tabel Bagian Tugas

| Bagian | Tugas | Link | Status | Kendala | Solusi |
| --- | --- | --- | --- | --- | --- |
| **Bagian A** | Autentikasi lengkap (Register, Login, Logout, Lupa Password, Verifikasi Email, Edit Profil), Migration `role` + Seeder 3 role, README Session/Hash/CSRF | [AuthController.php](./udacoding-academy/app/Http/Controllers/Auth/AuthController.php), [PasswordResetController.php](./udacoding-academy/app/Http/Controllers/Auth/PasswordResetController.php), [README.md](./README.md) | Selesai | Memastikan fitur lupa password dan verifikasi email tetap mudah diuji di lokal tanpa konfigurasi server email eksternal yang rumit. | Menggunakan driver `MAIL_MAILER=log` secara default pada `.env.example` sehingga link reset password & verifikasi langsung terlihat di `storage/logs/laravel.log` dan tetap kompatibel dengan Mailpit/Mailtrap. |
| **Bagian B** | Middleware kustom `role`, `CoursePolicy` & `ArticlePolicy`, Gate & `@can` di Blade, Halaman `403` kustom | [RoleMiddleware.php](./udacoding-academy/app/Http/Middleware/RoleMiddleware.php), [CoursePolicy.php](./udacoding-academy/app/Policies/CoursePolicy.php), [403.blade.php](./udacoding-academy/resources/views/errors/403.blade.php) | Selesai | Membedakan hak akses mentor agar hanya bisa mengedit kelas miliknya sendiri, bukan semua kelas di database. | Menambahkan foreign key `mentor_id` pada tabel `users`, lalu mengecek `$user->mentor_id === $course->mentor_id` di `CoursePolicy::update()`. |
| **Bagian C** | Dashboard Admin, Manajemen User, Mentor CRUD Artikel + Upload Sampul, Peserta Enrollments & Kelas Saya, Rate Limit Login | [DashboardController.php](./udacoding-academy/app/Http/Controllers/Admin/DashboardController.php), [UserController.php](./udacoding-academy/app/Http/Controllers/Admin/UserController.php), [ArticleController.php](./udacoding-academy/app/Http/Controllers/Mentor/ArticleController.php), [EnrollmentController.php](./udacoding-academy/app/Http/Controllers/EnrollmentController.php) | Selesai | Mencegah peserta mendaftar kelas yang sama dua kali serta mencegah nama file upload bentrok atau menyimpan format berbahaya. | Memberi constraint `unique(['user_id', 'course_id'])` di migration `enrollments` + `syncWithoutDetaching()`, serta memvalidasi `mimes:jpg,jpeg,png,webp` (maks 2 MB) dan menyimpan file dengan nama acak `Str::random(40)`. |

---

## 3. Tiga Hal Tersulit & Solusinya

1. **Memahami Perbedaan Middleware, Gate, dan Policy**
   - **Kendala:** Di awal sering bingung kapan harus pakai Middleware, kapan pakai Policy, dan kapan memakai `@can` di Blade.
   - **Solusi:** Membagi peran dengan jelas: Middleware `role` sebagai gerbang besar di pintu grup URL (`/admin`, `/mentor`, `/kelas-saya`), Policy sebagai aturan detail per data (cek apakah kelas/artikel benar milik user tersebut), dan `@can` di Blade hanya untuk menyembunyikan tombol di tampilan.
2. **Menghubungkan Akun Login Mentor (`users`) dengan Data Pengajar (`mentors`)**
   - **Kendala:** Tabel `courses` sejak Minggu 4 terhubung ke `mentor_id` (tabel `mentors`), sedangkan akun login berada di tabel `users`.
   - **Solusi:** Menambahkan kolom `mentor_id` (nullable foreign key ke `mentors`) pada tabel `users` lewat migration, sehingga `CoursePolicy` dapat mencocokkan `$user->mentor_id === $course->mentor_id` secara rapi.
3. **Menangani Akun Nonaktif dan Batas Percobaan Login (Rate Limiting)**
   - **Kendala:** Akun yang dinonaktifkan admin bisa saja masih memegang sesi login lama, dan form login rawan dicoba berulang-ulang (*brute force*).
   - **Solusi:** Menambahkan pengecekan `is_active` baik saat login di `AuthController` maupun di `RoleMiddleware` (otomatis logout jika dinonaktifkan), serta menerapkan `RateLimiter` (maks 5 kali gagal per menit) dengan pesan sisa detik tunggu yang jelas.

---

## 4. Target Belajar Minggu 6

1. **JavaScript Modern (ES6+) & Interaktivitas Frontend:** Memperdalam DOM manipulation, event handling, dan validasi interaktif di sisi browser.
2. **Fetch API & REST API di Laravel:** Belajar mengirim dan menerima data JSON secara asinkron tanpa reload halaman.
3. **Merapikan Pengalaman Pengguna (UX):** Membuat interaksi fitur seperti filter, pencarian, atau notifikasi terasa lebih cepat dan responsif.

---

## 5. Rencana Demo 5 Menit (Review Mingguan)

- **0:00 - 0:45:** Pengenalan singkat apa yang ditambahkan di Minggu 5 (Auth, RBAC 3 role, Panel Admin/Mentor/Peserta, Keamanan).
- **0:45 - 1:45 (Login sebagai Peserta):** Login `peserta@udacoding.test` -> coba akses `/admin` secara manual -> tunjukkan halaman **403 Kustom** -> buka katalog kelas -> klik **Daftar Kelas Ini** -> buka halaman **Kelas Saya** -> tunjukkan Edit Profil.
- **1:45 - 3:00 (Login sebagai Mentor):** Login `mentor@udacoding.test` -> buka **Panel Mentor** -> buat artikel baru + upload gambar sampul -> tampilkan artikel muncul di halaman publik -> buka **Kelas Saya (Mentor)** dan tunjukkan mentor hanya bisa edit kelas miliknya.
- **3:00 - 4:15 (Login sebagai Admin):** Login `admin@udacoding.test` -> tunjukkan **Dashboard Admin** (widget statistik + pendaftaran terbaru) -> buka **Kelola User** (ubah role / nonaktifkan akun dummy) -> tunjukkan tes **Rate Limit** saat salah password 5 kali di halaman login.
- **4:15 - 5:00:** Ceritakan singkat 3 kendala utama & solusinya, lalu tutup dengan target belajar Minggu 6.

---

## 6. Checklist Output yang Dikumpulkan

- [x] Folder `minggu-5/udacoding-academy/` lengkap + `.env.example` (tanpa `vendor/` dan tanpa `.env`)
- [x] `minggu-5/README.md` berisi akun demo 3 role, panduan instalasi, dan penjelasan Session, Hashing Password, serta CSRF
- [x] `minggu-5/laporan-minggu-5.md` & `minggu-5/slide-minggu-5.html`
- [ ] Video demo login sebagai 3 role berbeda (Admin, Mentor, Peserta - maks 3 menit)
