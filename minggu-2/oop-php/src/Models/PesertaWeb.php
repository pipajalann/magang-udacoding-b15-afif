<?php
declare(strict_types=1);

namespace App\Models;

// Karena masih dalam namespace App\Models yang sama, Peserta bisa langsung di-extends
class PesertaWeb extends Peserta
{
    public function __construct(
        string $nama,
        private string $stackUtama
    ) {
        parent::__construct($nama, 'Web Development');
    }

    public function getStackUtama(): string
    {
        return $this->stackUtama;
    }
}
