# Tugas Minggu 5 - Autentikasi, Otorisasi & Panel Multi-Role (Laravel)

Folder ini berisi lanjutan proyek **Udacoding Academy** dari Minggu 4 (`minggu-5/udacoding-academy/`). Pada Minggu 5, aplikasi dilengkapi sistem login/registrasi, hak akses berdasarkan peran (`admin`, `mentor`, `peserta`), panel kerja untuk tiap peran, upload sampul artikel yang aman, pendaftaran kelas (`enrollments`), serta pembatasan percobaan login (`rate limiting`).

---

## 1. Akun Demo Tiap Role

Semua akun demo berikut dibuat otomatis saat menjalankan `php artisan migrate:fresh --seed`:

| Role | Nama | Email | Password | Akses Utama |
| --- | --- | --- | --- | --- |
| **Admin** | Admin Udacoding | `admin@udacoding.test` | `password123` | Dashboard Admin, Kelola User (ubah role & aktif/nonaktif), Kelola Semua Kelas & Sampah, Kelola Artikel |
| **Mentor** | Budi Santoso (Mentor Demo) | `mentor@udacoding.test` | `password123` | Panel Mentor: Kelola Artikel miliknya sendiri (CRUD + upload sampul) & Edit Kelas miliknya sendiri |
| **Peserta** | Afif Peserta Demo | `peserta@udacoding.test` | `password123` | Daftar kelas di halaman detail kelas & melihat daftar kelas yang diikuti di halaman **Kelas Saya** (`/kelas-saya`) |

> Catatan: Akun baru yang mendaftar lewat halaman `/register` otomatis mendapatkan role **`peserta`**.

---

## 2. Cara Laravel Menjaga Keamanan Autentikasi

### A. Bagaimana Laravel Menyimpan Sesi Login (Session)
HTTP bersifat *stateless* (server langsung lupa siapa pengunjung setelah mengirim halaman). Supaya user tidak perlu login ulang di setiap klik halaman, Laravel menggunakan mekanisme **Session**:
1. Saat user berhasil login lewat `Auth::attempt()`, Laravel membuat **Session ID** acak yang panjang dan menyimpannya di browser user sebagai cookie terenkripsi (`laravel_session`, sifat `HttpOnly` agar tidak bisa dicuri lewat JavaScript).
2. Data asli sesi (seperti `user_id` yang sedang login) disimpan di sisi server (di proyek ini pada tabel database `sessions` sesuai konfigurasi `SESSION_DRIVER=database`).
3. Pada request berikutnya, browser mengirim cookie `laravel_session`, lalu Laravel mencocokkannya dengan data di server untuk mengenali user lewat `auth()->user()`.
4. Saat login, aplikasi memanggil `$request->session()->regenerate()` untuk mengganti ID sesi baru (mencegah serangan *Session Fixation*). Saat logout, sesi dihancurkan total lewat `invalidate()` dan `regenerateToken()`.

### B. Bagaimana Laravel Melakukan Hashing Password
Password **tidak pernah** disimpan dalam bentuk teks biasa (*plain text*) di database agar tetap aman meski database bocor:
1. Saat registrasi, ganti password, atau seeding, Laravel mengenkripsi password secara satu arah menggunakan algoritma **Bcrypt** lewat `Hash::make($password)` (atau cast `'password' => 'hashed'` pada model `User`).
2. Setiap hash menyertakan *salt* acak, sehingga dua user dengan password sama (`password123`) tetap menghasilkan string hash yang berbeda total di database.
3. Karena hashing bersifat satu arah, password asli tidak bisa didekripsi balik. Saat login, `Auth::attempt()` atau `Hash::check($input, $hashDiDb)` menghitung ulang hash dari input user dan mencocokkannya secara aman.

### C. Bagaimana Proteksi CSRF Bekerja
**CSRF (Cross-Site Request Forgery)** adalah serangan di mana situs web jahat diam-diam mengirim form (misalnya hapus data atau ubah role user) atas nama browser korban yang kebetulan masih login di aplikasi kita.
1. Laravel otomatis menghasilkan **CSRF Token** unik untuk setiap sesi user.
2. Setiap form yang mengubah data (`POST`, `PUT`, `PATCH`, `DELETE`) wajib menyertakan directive `@csrf` di Blade, yang mencetak `<input type="hidden" name="_token" value="...">`.
3. Middleware bawaan Laravel (`VerifyCsrfToken`) memeriksa apakah token dari form cocok dengan token di sesi server. Jika tidak ada atau tidak cocok, request langsung ditolak dengan status `419 Page Expired`.

---

## 3. Ringkasan Fitur Otorisasi & Panel

- **Middleware Kustom `role` (`app/Http/Middleware/RoleMiddleware.php`):**
  - Melindungi grup route `/admin` (`role:admin`), `/mentor` (`role:mentor,admin`), dan `/kelas-saya` (`role:peserta`).
  - Memastikan akun yang dinonaktifkan (`is_active = false`) langsung dikeluarkan otomatis.
  - Jika role tidak sesuai (misalnya `peserta` mencoba membuka `/admin`), Laravel menampilkan **halaman 403 kustom** (`resources/views/errors/403.blade.php`).
- **Policy (`CoursePolicy` & `ArticlePolicy`):**
  - `CoursePolicy`: Admin boleh semua aksi; Mentor hanya boleh melihat & mengedit kelas yang `mentor_id`-nya cocok dengan akun mentornya; Peserta hanya boleh melihat katalog publik.
  - `ArticlePolicy`: Admin boleh semua; Mentor hanya boleh mengedit & menghapus artikel miliknya sendiri (`$article->user_id === $user->id`).
- **Gate & Blade `@can`:**
  - Gate `access-admin`, `access-mentor`, dan `enroll-course` dipakai bersama `@can` di navbar, beranda, detail kelas, dan tabel admin agar tombol terlarang tidak muncul bagi user yang tidak berhak.
- **Rate Limiting Login (`throttle` & `RateLimiter`):**
  - Percobaan login salah dibatasi maksimal **5 kali per menit** per kombinasi email + IP. Jika melewati batas, muncul pesan error ramah lengkap dengan sisa detik tunggu.
- **Upload File Aman:**
  - Upload gambar kelas dan sampul artikel divalidasi `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` (maksimal 2 MB), disimpan di `storage/app/public/` dengan nama file acak (`Str::random(40)`), dan file lama dihapus otomatis saat diganti atau dihapus.

---

## 4. Cara Instalasi & Menjalankan di Lokal (Laragon / Windows)

1. Pastikan Apache/MySQL di Laragon aktif dan database `udacoding_academy` sudah dibuat di HeidiSQL / phpMyAdmin.
2. Buka PowerShell lalu masuk ke folder proyek:
   ```powershell
   cd C:\Users\pc\Documents\Magang\minggu-5\udacoding-academy
   ```
3. Hilangkan atribut read-only Windows pada folder `bootstrap\cache` dan `storage`:
   ```powershell
   attrib -R bootstrap\cache
   attrib -R storage
   attrib -R storage\* /S /D
   ```
4. Salin `.env.example` menjadi `.env` (jangan pernah commit `.env` ke GitHub):
   ```powershell
   Copy-Item .env.example .env
   ```
5. Jalankan persiapan Laravel (autoload package, app key, migrasi + seeder akun demo, dan symbolic link storage):
   ```powershell
   php artisan package:discover
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
6. Jalankan server pengembangan:
   ```powershell
   php artisan serve
   ```
7. Buka di browser: `http://127.0.0.1:8000`

### Cara Cek Email Lupa Password & Verifikasi Email
Secara default pada `.env.example`, `MAIL_MAILER=log`. Saat mencoba fitur **Lupa Password** (`/lupa-password`) atau **Verifikasi Email** (`/email/verify`), tautan email dapat langsung dilihat di file:
```text
minggu-5/udacoding-academy/storage/logs/laravel.log
```
Jika memakai **Mailpit** bawaan Laragon atau **Mailtrap**, cukup ubah nilai `MAIL_MAILER=smtp` beserta host dan port-nya di file `.env` lokal.
