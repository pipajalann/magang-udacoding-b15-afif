<?php
declare(strict_types=1);

// Namespace mencerminkan lokasi folder sesuai PSR-4: App\ -> src/
namespace App\Models;

class Peserta
{
    public function __construct(
        protected string $nama,
        protected string $divisi
    ) {}

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getDivisi(): string
    {
        return $this->divisi;
    }
}
