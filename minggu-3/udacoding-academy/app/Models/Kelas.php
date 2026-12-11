<?php

namespace App\Models;

/**
 * Model sederhana berbasis array untuk data Program/Kelas (belum memakai Eloquent).
 */
class Kelas
{
    public static function daftarKategori(): array
    {
        return [
            'web'    => 'Web Development',
            'mobile' => 'Mobile Development',
            'uiux'   => 'UI/UX Design',
            'ai'     => 'AI & Data',
        ];
    }

    public static function all(): array
    {
        return [
            [
                'slug'           => 'fullstack-web-laravel',
                'judul'          => 'Fullstack Web Laravel 12 Minggu',
                'kategori'       => 'web',
                'kategori_label' => 'Web Development',
                'level'          => 'Pemula - Menengah',
                'durasi'         => '12 Minggu',
                'harga'          => 'Rp 2.500.000',
                'unggulan'       => true,
                'ringkasan'      => 'Belajar dari HTML, CSS, PHP OOP, MySQL hingga membangun aplikasi web modern dengan Laravel.',
                'deskripsi'      => 'Program intensif untuk calon Web Developer. Peserta membangun beberapa proyek portofolio nyata mulai dari landing page responsif, aplikasi CRUD PDO, hingga aplikasi fullstack Laravel siap deploy.',
                'silabus'        => [
                    'Minggu 1-2: Git/GitHub, HTML5 Semantik, dan CSS3 Responsif',
                    'Minggu 3-4: PHP Dasar, OOP PHP, dan Composer Autoload',
                    'Minggu 5-8: MySQL, Laravel MVC, Routing, Blade, dan Eloquent ORM',
                    'Minggu 9-12: Autentikasi, REST API, Testing, dan Final Project Demo Day',
                ],
            ],
            [
                'slug'           => 'frontend-modern-javascript',
                'judul'          => 'Frontend Modern & JavaScript ES6+',
                'kategori'       => 'web',
                'kategori_label' => 'Web Development',
                'level'          => 'Pemula',
                'durasi'         => '8 Minggu',
                'harga'          => 'Rp 1.800.000',
                'unggulan'       => false,
                'ringkasan'      => 'Kuasai JavaScript modern, manipulasi DOM, Fetch API, dan antarmuka web yang responsif.',
                'deskripsi'      => 'Cocok untuk kamu yang ingin fokus di tampilan dan interaksi web. Membahas desain responsif, aksesibilitas Lighthouse, manajemen state sederhana, dan integrasi API.',
                'silabus'        => [
                    'Minggu 1-2: Layout Flexbox, CSS Grid, dan Desain Responsif',
                    'Minggu 3-4: Logika JavaScript ES6+ dan Manipulasi DOM',
                    'Minggu 5-6: Asynchronous JS, Fetch API, dan Validasi Form',
                    'Minggu 7-8: Mini Project Dashboard Interaktif dan Deployment',
                ],
            ],
            [
                'slug'           => 'backend-api-php-mysql',
                'judul'          => 'Backend REST API dengan PHP & MySQL',
                'kategori'       => 'web',
                'kategori_label' => 'Web Development',
                'level'          => 'Menengah',
                'durasi'         => '8 Minggu',
                'harga'          => 'Rp 2.100.000',
                'unggulan'       => false,
                'ringkasan'      => 'Rancang database relasional, autentikasi aman, dan endpoint REST API berstandar industri.',
                'deskripsi'      => 'Mempelajari perancangan ERD, optimasi query MySQL, autentikasi berbasis token, pencegahan SQL Injection/XSS/CSRF, serta dokumentasi API.',
                'silabus'        => [
                    'Minggu 1-2: Desain ERD, Normalisasi, dan Relasi Tabel MySQL',
                    'Minggu 3-4: Struktur REST API, JSON Response, dan Validasi',
                    'Minggu 5-6: Autentikasi, Role Access Control, dan Keamanan Web',
                    'Minggu 7-8: Dokumentasi API dan Integrasi ke Client App',
                ],
            ],
            [
                'slug'           => 'flutter-mobile-app',
                'judul'          => 'Flutter Mobile App Android & iOS',
                'kategori'       => 'mobile',
                'kategori_label' => 'Mobile Development',
                'level'          => 'Pemula - Menengah',
                'durasi'         => '10 Minggu',
                'harga'          => 'Rp 2.400.000',
                'unggulan'       => true,
                'ringkasan'      => 'Bangun aplikasi Android dan iOS dari satu basis kode menggunakan Dart dan Flutter.',
                'deskripsi'      => 'Peserta belajar bahasa Dart, widget layout Flutter, navigasi antar layar, state management dasar, hingga menghubungkan aplikasi mobile ke REST API.',
                'silabus'        => [
                    'Minggu 1-2: Dasar Bahasa Dart dan OOP untuk Mobile',
                    'Minggu 3-5: Widget Layout, Form, dan Navigasi Flutter',
                    'Minggu 6-8: State Management dan Konsumsi REST API',
                    'Minggu 9-10: Build APK dan Final Project Aplikasi Mobile',
                ],
            ],
            [
                'slug'           => 'kotlin-android-dasar',
                'judul'          => 'Android Native Dasar dengan Kotlin',
                'kategori'       => 'mobile',
                'kategori_label' => 'Mobile Development',
                'level'          => 'Pemula',
                'durasi'         => '8 Minggu',
                'harga'          => 'Rp 1.950.000',
                'unggulan'       => false,
                'ringkasan'      => 'Mulai perjalanan sebagai Android Developer native dengan Kotlin dan Android Studio.',
                'deskripsi'      => 'Membahas sintaks Kotlin, arsitektur Activity/Fragment, penyimpanan data lokal, hingga pembuatan aplikasi katalog sederhana.',
                'silabus'        => [
                    'Minggu 1-2: Pengenalan Android Studio dan Dasar Kotlin',
                    'Minggu 3-4: Layout XML, RecyclerView, dan Intent',
                    'Minggu 5-6: Penyimpanan Lokal dan Koneksi HTTP',
                    'Minggu 7-8: Proyek Mini Aplikasi Katalog Android',
                ],
            ],
            [
                'slug'           => 'uiux-design-figma',
                'judul'          => 'UI/UX Design & Prototyping dengan Figma',
                'kategori'       => 'uiux',
                'kategori_label' => 'UI/UX Design',
                'level'          => 'Pemula',
                'durasi'         => '6 Minggu',
                'harga'          => 'Rp 1.500.000',
                'unggulan'       => true,
                'ringkasan'      => 'Pelajari riset pengguna, wireframe, design system, hingga prototype interaktif di Figma.',
                'deskripsi'      => 'Dirancang bagi pemula yang ingin menghasilkan desain antarmuka web dan mobile yang nyaman digunakan serta siap diserahkan ke tim developer.',
                'silabus'        => [
                    'Minggu 1-2: Prinsip UX, User Flow, dan Wireframing',
                    'Minggu 3-4: Tipografi, Warna, Auto Layout, dan Component Figma',
                    'Minggu 5-6: Prototyping Interaktif, Usability Testing, dan Hand-off',
                ],
            ],
            [
                'slug'           => 'design-system-aksesibilitas',
                'judul'          => 'Design System & Web Accessibility',
                'kategori'       => 'uiux',
                'kategori_label' => 'UI/UX Design',
                'level'          => 'Menengah',
                'durasi'         => '6 Minggu',
                'harga'          => 'Rp 1.650.000',
                'unggulan'       => false,
                'ringkasan'      => 'Susun komponen UI konsisten dengan standar kontras warna dan aksesibilitas WCAG.',
                'deskripsi'      => 'Fokus membangun perpustakaan komponen skala tim, dokumentasi token warna/spasi, serta kolaborasi erat antara desainer dan frontend engineer.',
                'silabus'        => [
                    'Minggu 1-2: Design Tokens (Warna, Spasi, Tipografi)',
                    'Minggu 3-4: Komponen Varian dan Dokumentasi Design System',
                    'Minggu 5-6: Audit Kontras WCAG dan Kolaborasi Dev Hand-off',
                ],
            ],
            [
                'slug'           => 'python-data-ai-dasar',
                'judul'          => 'Python untuk Data & AI Dasar',
                'kategori'       => 'ai',
                'kategori_label' => 'AI & Data',
                'level'          => 'Pemula',
                'durasi'         => '8 Minggu',
                'harga'          => 'Rp 2.200.000',
                'unggulan'       => false,
                'ringkasan'      => 'Belajar Python, pengolahan data, visualisasi, dan pengenalan model Machine Learning.',
                'deskripsi'      => 'Langkah awal masuk dunia data dan AI. Peserta mempraktikkan analisis dataset nyata, pembersihan data, serta membangun model prediksi sederhana.',
                'silabus'        => [
                    'Minggu 1-2: Dasar Python dan Struktur Data',
                    'Minggu 3-4: Olah Data dengan Pandas dan Visualisasi Grafik',
                    'Minggu 5-6: Pengenalan Machine Learning (Klasifikasi & Regresi)',
                    'Minggu 7-8: Mini Project Prediksi Data Sederhana',
                ],
            ],
        ];
    }

    public static function unggulan(): array
    {
        return array_values(array_filter(self::all(), fn (array $k): bool => $k['unggulan']));
    }

    public static function byKategori(?string $kategori): array
    {
        if ($kategori === null || $kategori === '' || !array_key_exists($kategori, self::daftarKategori())) {
            return self::all();
        }

        return array_values(array_filter(self::all(), fn (array $k): bool => $k['kategori'] === $kategori));
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $kelas) {
            if ($kelas['slug'] === $slug) {
                return $kelas;
            }
        }

        return null;
    }
}
