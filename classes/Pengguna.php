<?php
/**
 * Class Pengguna
 *
 * Model untuk tabel `pengguna` (id_pengguna, nama, email).
 * Mewarisi getAll(), getById(), dan delete() dari class Model.
 */
class Pengguna extends Model
{
    protected $table      = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    /** Kolom formulir yang diterima dari pengguna */
    public const FIELDS = ['nama', 'email'];

    /**
     * Create: menyimpan pengguna baru memakai prepared statement.
     *
     * @param array $data ['nama' => ..., 'email' => ...]
     * @return bool true jika berhasil disimpan
     */
    public function create(array $data): bool
    {
        $sql  = 'INSERT INTO pengguna (nama, email) VALUES (:nama, :email)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nama'  => $data['nama'],
            ':email' => $data['email'],
        ]);
    }

    /**
     * Update: mengubah nama & email pengguna berdasarkan ID.
     *
     * @param int   $id   ID pengguna
     * @param array $data ['nama' => ..., 'email' => ...]
     * @return bool true jika query berhasil dijalankan
     */
    public function update(int $id, array $data): bool
    {
        $sql  = 'UPDATE pengguna SET nama = :nama, email = :email WHERE id_pengguna = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nama'  => $data['nama'],
            ':email' => $data['email'],
            ':id'    => $id,
        ]);
    }

    /**
     * Mengecek apakah email sudah dipakai pengguna lain (email bersifat UNIQUE).
     *
     * @param string   $email     Email yang dicek
     * @param int|null $excludeId ID yang dikecualikan (pengguna yang sedang diedit)
     * @return bool true jika email sudah dipakai
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql    = 'SELECT COUNT(*) FROM pengguna WHERE email = :email';
        $params = [':email' => $email];

        if ($excludeId !== null) {
            $sql .= ' AND id_pengguna <> :id';
            $params[':id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Validasi formulir pengguna (FR-C.3, NFR-I.10):
     * nama wajib & maks 100 karakter; email wajib, format benar, maks 100, dan unik.
     *
     * @param array    $data Data formulir yang sudah dibersihkan
     * @param int|null $id   ID pengguna saat edit, null saat tambah
     * @return array Pesan error per kolom
     */
    public function validate(array $data, ?int $id = null): array
    {
        $v = new Validator($data);
        $v->required('nama', 'Nama')
          ->maxLength('nama', 'Nama', 100)
          ->required('email', 'Email')
          ->email('email', 'Email')
          ->maxLength('email', 'Email', 100);

        // Cek email ganda hanya jika format email sudah benar
        if (!$v->hasError('email') && $this->emailExists($data['email'], $id)) {
            $v->addError('email', 'Email sudah terdaftar, gunakan email lain.');
        }

        return $v->getErrors();
    }
}
