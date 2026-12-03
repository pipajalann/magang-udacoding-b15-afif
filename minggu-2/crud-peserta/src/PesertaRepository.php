<?php
declare(strict_types=1);

/**
 * Class PesertaRepository membungkus seluruh query SQL tabel peserta & divisi
 * menggunakan PDO Prepared Statement (aman dari SQL Injection).
 */
class PesertaRepository
{
    public function __construct(private PDO $pdo) {}

    public function ambilSemuaDivisi(): array
    {
        $stmt = $this->pdo->query('SELECT id, nama_divisi FROM divisi ORDER BY nama_divisi ASC');
        return $stmt->fetchAll();
    }

    /**
     * Mengambil daftar peserta (JOIN divisi) dengan pencarian, filter divisi, dan pagination.
     */
    public function ambilDaftar(string $cari, int $divisiId, int $halaman, int $perHalaman = 5): array
    {
        $where  = [];
        $params = [];

        if ($cari !== '') {
            $where[]         = '(p.nama LIKE :cari_nama OR p.kampus LIKE :cari_kampus)';
            $params[':cari_nama']   = '%' . $cari . '%';
            $params[':cari_kampus'] = '%' . $cari . '%';
        }

        if ($divisiId > 0) {
            $where[]              = 'p.divisi_id = :divisi_id';
            $params[':divisi_id'] = $divisiId;
        }

        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $offset   = ($halaman - 1) * $perHalaman;

        $sql = "SELECT p.*, d.nama_divisi
                FROM peserta p
                INNER JOIN divisi d ON p.divisi_id = d.id
                {$sqlWhere}
                ORDER BY p.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $perHalaman, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function hitungTotal(string $cari, int $divisiId): int
    {
        $where  = [];
        $params = [];

        if ($cari !== '') {
            $where[]                = '(nama LIKE :cari_nama OR kampus LIKE :cari_kampus)';
            $params[':cari_nama']   = '%' . $cari . '%';
            $params[':cari_kampus'] = '%' . $cari . '%';
        }

        if ($divisiId > 0) {
            $where[]              = 'divisi_id = :divisi_id';
            $params[':divisi_id'] = $divisiId;
        }

        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $stmt     = $this->pdo->prepare("SELECT COUNT(*) FROM peserta {$sqlWhere}");
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function cariById(int $id): ?array
    {
        $sql = 'SELECT p.*, d.nama_divisi
                FROM peserta p
                INNER JOIN divisi d ON p.divisi_id = d.id
                WHERE p.id = :id
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function emailSudahAda(string $email, ?int $ignoreId = null): bool
    {
        if ($ignoreId !== null) {
            $stmt = $this->pdo->prepare('SELECT id FROM peserta WHERE email = :email AND id != :id LIMIT 1');
            $stmt->execute([':email' => $email, ':id' => $ignoreId]);
        } else {
            $stmt = $this->pdo->prepare('SELECT id FROM peserta WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
        }

        return (bool) $stmt->fetch();
    }

    public function tambah(array $data): int
    {
        $sql = 'INSERT INTO peserta (nama, email, no_hp, kampus, divisi_id, foto, status)
                VALUES (:nama, :email, :no_hp, :kampus, :divisi_id, :foto, :status)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nama'      => $data['nama'],
            ':email'     => $data['email'],
            ':no_hp'     => $data['no_hp'],
            ':kampus'    => $data['kampus'],
            ':divisi_id' => $data['divisi_id'],
            ':foto'      => $data['foto'],
            ':status'    => $data['status'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function ubah(int $id, array $data): bool
    {
        $sql = 'UPDATE peserta
                SET nama = :nama, email = :email, no_hp = :no_hp,
                    kampus = :kampus, divisi_id = :divisi_id, foto = :foto, status = :status
                WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id'        => $id,
            ':nama'      => $data['nama'],
            ':email'     => $data['email'],
            ':no_hp'     => $data['no_hp'],
            ':kampus'    => $data['kampus'],
            ':divisi_id' => $data['divisi_id'],
            ':foto'      => $data['foto'],
            ':status'    => $data['status'],
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM peserta WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
