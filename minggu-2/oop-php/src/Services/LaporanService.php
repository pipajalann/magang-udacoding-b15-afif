<?php
declare(strict_types=1);

namespace App\Services;

// Mengimpor class dari namespace lain (App\Models) menggunakan "use"
use App\Models\PesertaWeb;

class LaporanService
{
    public function buatRingkasan(PesertaWeb $peserta): string
    {
        return "{$peserta->getNama()} ({$peserta->getDivisi()}) sedang mempelajari {$peserta->getStackUtama()}.";
    }
}
