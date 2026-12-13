<?php
/**
 * Class Model (abstrak)
 *
 * Induk untuk semua model tabel. Berisi operasi yang sama untuk semua tabel:
 * Read (getAll, getById) dan Delete. Create, Update, dan validasi berbeda
 * per tabel, jadi dibuat abstrak dan wajib diisi oleh class turunan
 * (Pengguna, Produk).
 *
 * Nama tabel dan primary key berasal dari properti class, BUKAN dari input
 * pengguna, sehingga aman dipakai langsung di query.
 */
abstract class Model
{
    /** @var PDO Koneksi database */
    protected $db;

    /** @var string Nama tabel di database */
    protected $table;

    /** @var string Nama kolom primary key */
    protected $primaryKey;

    /**
     * Mengambil koneksi dari class Database saat objek dibuat.
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Read: mengambil semua baris tabel, diurutkan berdasarkan primary key.
     *
     * @return array Daftar data (array kosong jika tabel kosong)
     */
    public function getAll(): array
    {
        $sql  = "SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Read: mengambil satu baris berdasarkan ID.
     *
     * @param int $id ID data yang dicari
     * @return array|null Data jika ditemukan, null jika tidak ada
     */
    public function getById(int $id): ?array
    {
        $sql  = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Delete: menghapus satu baris berdasarkan ID.
     *
     * @param int $id ID data yang dihapus
     * @return bool true jika ada baris yang terhapus, false jika ID tidak ada
     */
    public function delete(int $id): bool
    {
        $sql  = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Create: menambah data baru (diisi class turunan).
     *
     * @param array $data Data yang sudah dibersihkan & divalidasi
     * @return bool
     */
    abstract public function create(array $data): bool;

    /**
     * Update: mengubah data berdasarkan ID (diisi class turunan).
     *
     * @param int   $id   ID data yang diubah
     * @param array $data Data baru yang sudah dibersihkan & divalidasi
     * @return bool
     */
    abstract public function update(int $id, array $data): bool;

    /**
     * Validasi data formulir (diisi class turunan).
     *
     * @param array    $data Data formulir
     * @param int|null $id   ID data yang sedang diubah (null saat tambah)
     * @return array Daftar pesan error, kosong jika valid
     */
    abstract public function validate(array $data, ?int $id = null): array;
}
