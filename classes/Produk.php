<?php
/**
 * Class Produk
 *
 * Model untuk tabel `produk` (id_produk, nama_produk, harga, stok).
 * Mewarisi getAll(), getById(), dan delete() dari class Model.
 */
class Produk extends Model
{
    protected $table      = 'produk';
    protected $primaryKey = 'id_produk';

    /** Kolom formulir yang diterima dari pengguna */
    public const FIELDS = ['nama_produk', 'harga', 'stok'];

    /**
     * Create: menyimpan produk baru memakai prepared statement.
     * Harga & stok dikirim sebagai integer (PDO::PARAM_INT).
     *
     * @param array $data ['nama_produk' => ..., 'harga' => ..., 'stok' => ...]
     * @return bool true jika berhasil disimpan
     */
    public function create(array $data): bool
    {
        $sql  = 'INSERT INTO produk (nama_produk, harga, stok) VALUES (:nama_produk, :harga, :stok)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nama_produk', $data['nama_produk'], PDO::PARAM_STR);
        $stmt->bindValue(':harga', (int) $data['harga'], PDO::PARAM_INT);
        $stmt->bindValue(':stok', (int) $data['stok'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Update: mengubah data produk berdasarkan ID.
     *
     * @param int   $id   ID produk
     * @param array $data ['nama_produk' => ..., 'harga' => ..., 'stok' => ...]
     * @return bool true jika query berhasil dijalankan
     */
    public function update(int $id, array $data): bool
    {
        $sql  = 'UPDATE produk SET nama_produk = :nama_produk, harga = :harga, stok = :stok
                 WHERE id_produk = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nama_produk', $data['nama_produk'], PDO::PARAM_STR);
        $stmt->bindValue(':harga', (int) $data['harga'], PDO::PARAM_INT);
        $stmt->bindValue(':stok', (int) $data['stok'], PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Validasi formulir produk (FR-C.3, NFR-I.10):
     * nama produk wajib & maks 100 karakter; harga & stok wajib,
     * berupa bilangan bulat, dan tidak boleh negatif.
     *
     * @param array    $data Data formulir yang sudah dibersihkan
     * @param int|null $id   Tidak dipakai di produk (tidak ada kolom unik)
     * @return array Pesan error per kolom
     */
    public function validate(array $data, ?int $id = null): array
    {
        $v = new Validator($data);
        $v->required('nama_produk', 'Nama Produk')
          ->maxLength('nama_produk', 'Nama Produk', 100)
          ->required('harga', 'Harga')
          ->integer('harga', 'Harga', 0)
          ->required('stok', 'Stok')
          ->integer('stok', 'Stok', 0);

        return $v->getErrors();
    }
}
