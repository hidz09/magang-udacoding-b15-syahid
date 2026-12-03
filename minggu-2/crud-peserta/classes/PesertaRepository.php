<?php

class PesertaRepository
{
    // Property untuk menyimpan koneksi database.
    private PDO $pdo;

    // Constructor untuk menerima koneksi PDO.
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Mengambil semua data peserta beserta nama divisinya.
    public function getAll(): array
    {
        $sql = "SELECT peserta.*, divisi.nama_divisi
                FROM peserta
                JOIN divisi ON peserta.divisi_id = divisi.id
                ORDER BY peserta.id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // Mengambil satu data peserta berdasarkan ID.
    public function getById(int $id): array|false
    {
        $sql = "SELECT peserta.*, divisi.nama_divisi
                FROM peserta
                JOIN divisi ON peserta.divisi_id = divisi.id
                WHERE peserta.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();

        
    }


    // Mengambil semua data divisi untuk pilihan pada form.
public function getDivisi(): array
{
    $sql = "SELECT * FROM divisi ORDER BY nama_divisi ASC";

    $stmt = $this->pdo->query($sql);

    return $stmt->fetchAll();
}


// Menambahkan data peserta baru ke database.
public function create(array $data): bool
{
    $sql = "INSERT INTO peserta
            (nama, email, no_hp, kampus, divisi_id, status)
            VALUES
            (:nama, :email, :no_hp, :kampus, :divisi_id, :status)";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        'nama' => $data['nama'],
        'email' => $data['email'],
        'no_hp' => $data['no_hp'],
        'kampus' => $data['kampus'],
        'divisi_id' => $data['divisi_id'],
        'status' => $data['status']
    ]);
}
// Memeriksa apakah email sudah digunakan peserta lain.
public function emailExists(string $email): bool
{
    $sql = "SELECT id FROM peserta WHERE email = :email LIMIT 1";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['email' => $email]);

    return $stmt->fetch() !== false;
}


// Mengubah data peserta berdasarkan ID.
public function update(int $id, array $data): bool
{
    $sql = "UPDATE peserta SET
            nama = :nama,
            email = :email,
            no_hp = :no_hp,
            kampus = :kampus,
            divisi_id = :divisi_id,
            foto = :foto,
            status = :status
            WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        'nama' => $data['nama'],
        'email' => $data['email'],
        'no_hp' => $data['no_hp'],
        'kampus' => $data['kampus'],
        'divisi_id' => $data['divisi_id'],
        'foto' => $data['foto'],
        'status' => $data['status'],
        'id' => $id
    ]);
}


// Menghapus data peserta berdasarkan ID.
public function delete(int $id): bool
{
    $sql = "DELETE FROM peserta WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        'id' => $id
    ]);
}



public function countAll(string $keyword = '', int $divisiId = 0): int
{
    $sql = "SELECT COUNT(*) FROM peserta WHERE 1=1";
    $params = [];

    if ($keyword !== '') {
        $sql .= " AND (nama LIKE :nama OR kampus LIKE :kampus)";

        $params['nama'] = "%{$keyword}%";
        $params['kampus'] = "%{$keyword}%";
    }

    if ($divisiId > 0) {
        $sql .= " AND divisi_id = :divisi_id";

        $params['divisi_id'] = $divisiId;
    }

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);

    return (int) $stmt->fetchColumn();
}

public function getPaginated(
    string $keyword = '',
    int $divisiId = 0,
    int $limit = 5,
    int $offset = 0
): array {
    $sql = "SELECT peserta.*, divisi.nama_divisi
            FROM peserta
            JOIN divisi ON peserta.divisi_id = divisi.id
            WHERE 1=1";

    $params = [];

    if ($keyword !== '') {
        $sql .= " AND (peserta.nama LIKE :nama OR peserta.kampus LIKE :kampus)";

        $params['nama'] = "%{$keyword}%";
        $params['kampus'] = "%{$keyword}%";
    }

    if ($divisiId > 0) {
        $sql .= " AND peserta.divisi_id = :divisi_id";

        $params['divisi_id'] = $divisiId;
    }

    $sql .= " ORDER BY peserta.id DESC LIMIT :limit OFFSET :offset";

    $stmt = $this->pdo->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue(':' . $key, $value);
    }

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll();
}


}

