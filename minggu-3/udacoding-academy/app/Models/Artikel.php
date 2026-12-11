<?php

namespace App\Models;

/**
 * Model sederhana berbasis array untuk data Artikel (belum memakai Eloquent).
 */
class Artikel
{
    public static function all(): array
    {
        return [
            [
                'slug'       => 'kenapa-git-wajib-untuk-developer-pemula',
                'judul'      => 'Kenapa Git & Pull Request Wajib Dikuasai Sejak Minggu Pertama',
                'kategori'   => 'Git & Workflow',
                'penulis'    => 'Tim Udacoding (Contoh)',
                'tanggal'    => '1 Desember 2026',
                'waktu_baca' => '4 menit baca',
                'ringkasan'  => 'Memahami branch, Conventional Commits, dan Pull Request agar kerja tim tidak saling menimpa kode.',
                'isi'        => [
                    'Banyak pemula mengira Git hanya berguna untuk mengunggah kode ke GitHub agar tidak hilang. Padahal di dunia kerja, Git adalah alat utama agar banyak developer bisa bekerja di satu proyek secara bersamaan tanpa merusak kode utama.',
                    'Dengan memisahkan pekerjaan ke branch seperti feature/landing-page dan menulis commit berformat Conventional Commits (feat:, fix:, docs:), seluruh tim langsung memahami perubahan apa yang dibuat.',
                    'Sebelum kode digabungkan ke branch main, Pull Request membuka ruang diskusi dan code review. Kebiasaan sederhana ini membantu mendeteksi bug lebih awal dan menjaga kualitas kode tetap konsisten.',
                ],
            ],
            [
                'slug'       => 'css-murni-flexbox-vs-grid',
                'judul'      => 'Kapan Pakai Flexbox dan Kapan Pakai CSS Grid?',
                'kategori'   => 'Frontend',
                'penulis'    => 'Tim Udacoding (Contoh)',
                'tanggal'    => '3 Desember 2026',
                'waktu_baca' => '5 menit baca',
                'ringkasan'  => 'Panduan praktis memilih Flexbox atau CSS Grid supaya layout halaman web tetap rapi di HP maupun desktop.',
                'isi'        => [
                    'Flexbox dan CSS Grid bukan saling menggantikan, melainkan saling melengkapi. Cara paling mudah membedakannya adalah melihat arah tata letaknya.',
                    'Gunakan Flexbox ketika kamu mengatur elemen dalam satu arah saja (sebaris horizontal atau satu kolom vertikal), misalnya navbar, grup tombol, atau daftar kartu yang fleksibel.',
                    'Gunakan CSS Grid ketika kamu membutuhkan struktur dua dimensi (baris dan kolom sekaligus), seperti katalog 8 kelas yang otomatis berubah dari 1 kolom di HP, 2 kolom di tablet, hingga 3 atau 4 kolom di desktop.',
                ],
            ],
            [
                'slug'       => 'oop-php-sebelum-belajar-laravel',
                'judul'      => 'Bekal OOP PHP yang Paling Sering Terpakai di Laravel',
                'kategori'   => 'PHP & Backend',
                'penulis'    => 'Tim Udacoding (Contoh)',
                'tanggal'    => '5 Desember 2026',
                'waktu_baca' => '5 menit baca',
                'ringkasan'  => 'Class, Inheritance, Namespace, dan Composer Autoload adalah empat konsep yang langsung kamu temui begitu membuka proyek Laravel.',
                'isi'        => [
                    'Saat pertama kali membuka folder proyek Laravel, kamu akan langsung melihat kata kunci namespace, use, class, dan extends hampir di setiap file.',
                    'Itulah alasan OOP PHP dan Composer PSR-4 dipelajari terlebih dahulu. Ketika kamu menulis Controller atau Model di Laravel, sebenarnya kamu sedang mewarisi class bawaan Laravel dan memanfaatkan autoload Composer.',
                    'Begitu konsep Class, Method, Visibility, dan Namespace sudah dipahami, membaca dokumentasi Laravel terasa jauh lebih ringan dan masuk akal.',
                ],
            ],
            [
                'slug'       => 'tiga-keamanan-dasar-aplikasi-web',
                'judul'      => '3 Celah Keamanan Dasar Web: SQL Injection, XSS, dan CSRF',
                'kategori'   => 'Keamanan Web',
                'penulis'    => 'Tim Udacoding (Contoh)',
                'tanggal'    => '7 Desember 2026',
                'waktu_baca' => '6 menit baca',
                'ringkasan'  => 'Kenali cara kerja tiga serangan web paling umum dan bagaimana PHP PDO serta Laravel melindunginya.',
                'isi'        => [
                    'Aplikasi yang bisa berjalan saja belum cukup jika mudah dibobol. Ada tiga ancaman klasik yang wajib dipahami setiap web developer: SQL Injection, XSS, dan CSRF.',
                    'SQL Injection dicegah dengan Prepared Statement (PDO atau Query Builder/Eloquent Laravel) agar input pengguna tidak pernah dieksekusi sebagai perintah SQL.',
                    'XSS dicegah dengan escaping output memakai htmlspecialchars() atau sintaks {{ }} di Blade, sedangkan CSRF dicegah dengan menyertakan token rahasia (@csrf) pada setiap form POST, PUT, dan DELETE.',
                ],
            ],
            [
                'slug'       => 'memahami-alur-mvc-di-laravel',
                'judul'      => 'Memahami Alur Route, Controller, dan Blade di Laravel',
                'kategori'   => 'Laravel',
                'penulis'    => 'Tim Udacoding (Contoh)',
                'tanggal'    => '9 Desember 2026',
                'waktu_baca' => '4 menit baca',
                'ringkasan'  => 'Bagaimana sebuah alamat URL diproses Laravel dari routes/web.php hingga tampil rapi sebagai HTML di browser.',
                'isi'        => [
                    'Keunggulan utama Laravel adalah pembagian tugas yang jelas lewat pola MVC (Model - View - Controller). Setiap bagian punya rumah sendiri sehingga kode tidak bercampur aduk.',
                    'Ketika pengguna membuka alamat seperti /kelas/fullstack-web-laravel, file routes/web.php mencocokkan alamat tersebut lalu memanggil method show($slug) pada KelasController.',
                    'Controller mengambil data kelas dari Model Kelas::find($slug), mengembalikan 404 jika tidak ditemukan, lalu meneruskan datanya ke view Blade untuk ditampilkan secara bersih ke pengguna.',
                ],
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $artikel) {
            if ($artikel['slug'] === $slug) {
                return $artikel;
            }
        }

        return null;
    }
}
