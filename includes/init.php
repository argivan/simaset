<?php
/**
 * File   : includes/init.php
 * Fungsi : Dipanggil di awal setiap halaman. Menyalakan session, memuat
 *          konfigurasi, mendaftarkan autoload class, dan fungsi bantu.
 */

// Catat waktu mulai untuk mengukur waktu muat halaman (NFR-I.9)
define('APP_START', microtime(true));

session_start();
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/../config/config.php';

/**
 * Autoload: memuat file class secara otomatis dari folder config/ dan classes/
 * saat class pertama kali dipakai (misalnya new Pengguna()).
 */
spl_autoload_register(function (string $class): void {
    foreach (['config', 'classes'] as $folder) {
        $file = __DIR__ . "/../{$folder}/{$class}.php";
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

/**
 * Escape output HTML agar teks dari database tampil sebagai teks biasa
 * (mencegah XSS).
 *
 * @param mixed $value
 * @return string
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Pindah ke halaman lain lalu hentikan script.
 *
 * @param string $url
 */
function redirect(string $url): void
{
    header("Location: {$url}");
    exit;
}

/**
 * Format angka menjadi rupiah, contoh 10000000 -> Rp 10.000.000.
 *
 * @param int $angka
 * @return string
 */
function rupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Menentukan status stok produk untuk ditampilkan sebagai badge.
 * Contoh percabangan if...elseif...else.
 *
 * @param int $stok Jumlah stok
 * @return array ['label' => teks status, 'kelas' => kelas warna Bootstrap]
 */
function statusStok(int $stok): array
{
    if ($stok === 0) {
        return ['label' => 'Habis', 'kelas' => 'text-bg-danger'];
    } elseif ($stok <= BATAS_STOK_MENIPIS) {
        return ['label' => 'Menipis', 'kelas' => 'text-bg-warning'];
    } else {
        return ['label' => 'Tersedia', 'kelas' => 'text-bg-success'];
    }
}

/**
 * Mengambil ID dari URL (?id=...) dan memastikan berupa bilangan bulat positif.
 *
 * @return int|null null jika ID kosong/tidak valid
 */
function getIdFromUrl(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id ? (int) $id : null;
}
