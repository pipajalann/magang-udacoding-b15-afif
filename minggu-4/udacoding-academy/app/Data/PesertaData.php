<?php

namespace App\Data;

/**
 * Data peserta magang sederhana berbasis array (Minggu 3 belum memakai database).
 */
class PesertaData
{
    public static function all(): array
    {
        return [
            1 => [
                'id'     => 1,
                'nama'   => 'Afif Ananda Utama',
                'divisi' => 'Web Development',
                'kampus' => 'Politeknik Negeri Batam',
                'status' => 'Aktif',
            ],
            2 => [
                'id'     => 2,
                'nama'   => 'Muhammad Syahid',
                'divisi' => 'Web Development',
                'kampus' => 'Universitas Negeri Padang',
                'status' => 'Aktif',
            ],
            3 => [
                'id'     => 3,
                'nama'   => 'Nadia Kusuma',
                'divisi' => 'UI/UX Design',
                'kampus' => 'Institut Teknologi Bandung',
                'status' => 'Aktif',
            ],
            4 => [
                'id'     => 4,
                'nama'   => 'Raka Pratama',
                'divisi' => 'AI Engineering',
                'kampus' => 'Universitas Indonesia',
                'status' => 'Cuti',
            ],
        ];
    }

    public static function find(int $id): ?array
    {
        return self::all()[$id] ?? null;
    }
}
