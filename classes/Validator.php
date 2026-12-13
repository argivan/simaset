<?php
/**
 * Class Validator
 *
 * Membersihkan (sanitize) dan memvalidasi input formulir (FR-C.3, NFR-I.10).
 * Setiap aturan hanya menambah error pertama untuk satu kolom, sehingga
 * pesan yang muncul tidak menumpuk.
 * Method aturan mengembalikan $this agar bisa dirangkai (method chaining).
 */
class Validator
{
    /** @var array Data yang divalidasi */
    private $data;

    /** @var array Pesan error, kunci = nama kolom */
    private $errors = [];

    /** Batas nilai kolom INT di MySQL */
    private const INT_MAX = 2147483647;

    /**
     * @param array $data Data formulir yang sudah dibersihkan
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Membersihkan input: ambil hanya kolom yang diizinkan, ubah ke string,
     * hapus tag HTML/PHP, dan buang spasi di awal/akhir.
     *
     * @param array $input  Biasanya $_POST
     * @param array $fields Daftar kolom yang diizinkan
     * @return array Data bersih
     */
    public static function sanitize(array $input, array $fields): array
    {
        $clean = [];
        foreach ($fields as $field) {
            $value = isset($input[$field]) && is_scalar($input[$field]) ? (string) $input[$field] : '';
            $clean[$field] = trim(strip_tags($value));
        }
        return $clean;
    }

    /**
     * Aturan: kolom wajib diisi.
     */
    public function required(string $field, string $label): self
    {
        if (($this->data[$field] ?? '') === '') {
            $this->addError($field, "{$label} wajib diisi.");
        }
        return $this;
    }

    /**
     * Aturan: panjang maksimal karakter (sesuai VARCHAR di database).
     */
    public function maxLength(string $field, string $label, int $max): self
    {
        if (mb_strlen($this->data[$field] ?? '') > $max) {
            $this->addError($field, "{$label} maksimal {$max} karakter.");
        }
        return $this;
    }

    /**
     * Aturan: format email harus benar (contoh: nama@domain.com).
     * Dicek di server karena input HTML5 type="email" masih menerima "nama@domain".
     */
    public function email(string $field, string $label): self
    {
        $value = $this->data[$field] ?? '';
        if ($value !== '' && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->addError($field, "Format {$label} tidak valid (contoh: nama@domain.com).");
        }
        return $this;
    }

    /**
     * Aturan: harus bilangan bulat, tidak kurang dari $min, dan muat di kolom INT.
     */
    public function integer(string $field, string $label, int $min = 0): self
    {
        $value = $this->data[$field] ?? '';
        if ($value === '') {
            return $this;
        }

        if (!preg_match('/^-?\d+$/', $value)) {
            $this->addError($field, "{$label} harus berupa angka.");
        } elseif ((int) $value < $min) {
            $this->addError($field, "{$label} tidak boleh kurang dari {$min}.");
        } elseif (filter_var($value, FILTER_VALIDATE_INT, ['options' => ['max_range' => self::INT_MAX]]) === false) {
            $this->addError($field, "{$label} terlalu besar.");
        }
        return $this;
    }

    /**
     * Menambah pesan error untuk satu kolom (hanya error pertama yang disimpan).
     */
    public function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    /**
     * Mengecek apakah kolom tertentu sudah punya error.
     */
    public function hasError(string $field): bool
    {
        return isset($this->errors[$field]);
    }

    /**
     * Mengambil semua pesan error.
     *
     * @return array
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
