<?php
/**
 * Class Flash
 *
 * Menyimpan pesan notifikasi sementara di session, lalu ditampilkan sekali
 * oleh SweetAlert2 di halaman berikutnya (FR-C.1, NFR-I.8).
 */
class Flash
{
    private const KEY = 'flash';

    /**
     * Menyimpan pesan notifikasi.
     *
     * @param string       $icon     success | error | warning | info
     * @param string       $title    Judul notifikasi
     * @param string|array $messages Satu pesan atau daftar pesan
     */
    public static function set(string $icon, string $title, $messages): void
    {
        $_SESSION[self::KEY] = [
            'icon'     => $icon,
            'title'    => $title,
            'messages' => array_values((array) $messages),
        ];
    }

    /**
     * Mengambil lalu menghapus pesan notifikasi (hanya tampil sekali).
     *
     * @return array|null
     */
    public static function get(): ?array
    {
        if (!isset($_SESSION[self::KEY])) {
            return null;
        }
        $flash = $_SESSION[self::KEY];
        unset($_SESSION[self::KEY]);
        return $flash;
    }
}
