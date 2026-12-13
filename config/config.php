<?php
/**
 * File   : config/config.php
 * Fungsi : Menyimpan pengaturan koneksi database dan nama aplikasi.
 *          Bawaan Laragon: host localhost, user root, password kosong.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'simaset');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'SIMASET');

// Stok di bawah atau sama dengan angka ini dianggap "Menipis"
define('BATAS_STOK_MENIPIS', 5);
