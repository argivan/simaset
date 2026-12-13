<?php
/**
 * Class Database
 *
 * Mengelola koneksi ke MySQL/MariaDB memakai PDO.
 * Memakai pola Singleton: satu request hanya membuat satu koneksi.
 * ATTR_EMULATE_PREPARES = false membuat prepared statement benar-benar
 * dikirim ke server database (NFR-I.6).
 */
class Database
{
    /** @var Database|null Satu-satunya objek Database (Singleton) */
    private static $instance = null;

    /** @var PDO Objek koneksi PDO */
    private $connection;

    /**
     * Konstruktor dibuat private agar objek hanya bisa dibuat lewat getInstance().
     * Jika koneksi gagal, tampilkan pesan yang ramah tanpa membocorkan detail server.
     */
    private function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        try {
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error dilempar sebagai exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // hasil query berupa array asosiatif
                PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statement asli
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Koneksi database gagal. Pastikan MySQL di Laragon sudah berjalan '
                . 'dan database "simaset" sudah diimpor dari folder database/.');
        }
    }

    /**
     * Mengambil objek Database. Dibuat sekali, lalu dipakai ulang.
     *
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Mengambil objek PDO untuk menjalankan query.
     *
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
