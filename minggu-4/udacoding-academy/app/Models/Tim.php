<?php

namespace App\Models;

/**
 * Data fiktif (contoh) untuk halaman Tentang: timeline dan tim Udacoding Academy.
 */
class Tim
{
    public static function timeline(): array
    {
        return [
            ['tahun' => '2021', 'judul' => 'Awal Berdiri (Contoh)', 'ket' => 'Memulai kelas dasar pemrograman web dan mobile untuk mahasiswa serta pemula di Batam.'],
            ['tahun' => '2023', 'judul' => 'Program Bootcamp Intensif (Contoh)', 'ket' => 'Meluncurkan kurikulum berbasis proyek portofolio dan mentoring mingguan bersama praktisi.'],
            ['tahun' => '2025', 'judul' => 'Ekspansi Divisi UI/UX & AI (Contoh)', 'ket' => 'Menambahkan jalur belajar UI/UX Design dan Python AI untuk menjawab kebutuhan industri digital.'],
            ['tahun' => '2026', 'judul' => 'Batch 15 Udacoding Academy (Contoh)', 'ket' => 'Fokus membangun talenta siap kerja lewat kolaborasi tim Git, Laravel, dan proyek nyata.'],
        ];
    }

    public static function anggota(): array
    {
        return [
            ['inisial' => 'AR', 'nama' => 'Arif Budiman', 'peran' => 'Lead Mentor Web & Laravel', 'ket' => 'Fokus di arsitektur backend, keamanan web, dan code review peserta.'],
            ['inisial' => 'DL', 'nama' => 'Dina Lestari', 'peran' => 'UI/UX Design Mentor', 'ket' => 'Membimbing riset pengguna, design system Figma, dan aksesibilitas web.'],
            ['inisial' => 'FH', 'nama' => 'Fajar Hidayat', 'peran' => 'Mobile & Flutter Mentor', 'ket' => 'Berpengalaman membangun aplikasi lintas platform Android dan iOS.'],
            ['inisial' => 'SP', 'nama' => 'Salsa Putri', 'peran' => 'Program Coordinator', 'ket' => 'Mendampingi jadwal belajar, evaluasi mingguan, dan persiapan Demo Day.'],
        ];
    }
}
