<?php
/**
 * File   : tests/ValidatorTest.php
 * Fungsi : Pengujian unit (unit test) untuk class Validator dan fungsi statusStok()
 *          tanpa PHPUnit.
 * Cara   : Buka terminal di folder proyek, jalankan:
 *              php tests/ValidatorTest.php
 *          Tidak butuh database, karena yang diuji tidak mengakses database.
 */

require_once __DIR__ . '/../classes/Validator.php';
require_once __DIR__ . '/../includes/init.php'; // untuk fungsi statusStok()

$lulus = 0;
$gagal = 0;

/**
 * Mencatat hasil satu kasus uji dan mencetaknya ke layar.
 *
 * @param string $nama     Nama kasus uji
 * @param bool   $kondisi  true jika hasil sesuai harapan
 */
function uji(string $nama, bool $kondisi): void
{
    global $lulus, $gagal;
    if ($kondisi) {
        $lulus++;
        echo "[LULUS] {$nama}\n";
    } else {
        $gagal++;
        echo "[GAGAL] {$nama}\n";
    }
}

/**
 * Menjalankan aturan validasi pada satu nilai dan mengembalikan error-nya.
 *
 * @param string   $nilai  Nilai yang diuji
 * @param callable $aturan Fungsi yang memanggil aturan Validator
 * @return array Daftar error
 */
function cek(string $nilai, callable $aturan): array
{
    $v = new Validator(['kolom' => $nilai]);
    $aturan($v);
    return $v->getErrors();
}

echo "=== Unit Test Validator ===\n\n";

// --- sanitize() ---
$bersih = Validator::sanitize(['nama' => '  <b>Wawan</b>  ', 'lain' => 'x'], ['nama', 'email']);
uji('sanitize: buang tag HTML & spasi', $bersih['nama'] === 'Wawan');
uji('sanitize: kolom yang tidak dikirim menjadi string kosong', $bersih['email'] === '');
uji('sanitize: kolom di luar daftar diabaikan', !isset($bersih['lain']));
uji('sanitize: nilai array diubah jadi string kosong',
    Validator::sanitize(['nama' => ['a']], ['nama'])['nama'] === '');

// --- required() ---
uji('required: kosong -> error', !empty(cek('', fn($v) => $v->required('kolom', 'Nama'))));
uji('required: terisi -> lolos', empty(cek('Wawan', fn($v) => $v->required('kolom', 'Nama'))));

// --- maxLength() ---
uji('maxLength: 100 karakter -> lolos', empty(cek(str_repeat('a', 100), fn($v) => $v->maxLength('kolom', 'Nama', 100))));
uji('maxLength: 101 karakter -> error', !empty(cek(str_repeat('a', 101), fn($v) => $v->maxLength('kolom', 'Nama', 100))));

// --- email() ---
uji('email: Wawan@Ipwija.ac.id -> lolos', empty(cek('Wawan@Ipwija.ac.id', fn($v) => $v->email('kolom', 'Email'))));
uji('email: Wawan@ipwija -> error', !empty(cek('Wawan@ipwija', fn($v) => $v->email('kolom', 'Email'))));
uji('email: tanpa @ -> error', !empty(cek('wawan.ipwija.ac.id', fn($v) => $v->email('kolom', 'Email'))));

// --- integer() ---
uji('integer: 10000000 -> lolos', empty(cek('10000000', fn($v) => $v->integer('kolom', 'Harga', 0))));
uji('integer: 0 -> lolos', empty(cek('0', fn($v) => $v->integer('kolom', 'Stok', 0))));
uji('integer: "Sepuluh Ribu" -> error', !empty(cek('Sepuluh Ribu', fn($v) => $v->integer('kolom', 'Harga', 0))));
uji('integer: -1 -> error', !empty(cek('-1', fn($v) => $v->integer('kolom', 'Stok', 0))));
uji('integer: 12.5 -> error', !empty(cek('12.5', fn($v) => $v->integer('kolom', 'Stok', 0))));
uji('integer: melebihi batas INT -> error', !empty(cek('9999999999', fn($v) => $v->integer('kolom', 'Harga', 0))));

// --- addError() hanya menyimpan error pertama ---
$v = new Validator(['kolom' => '']);
$v->addError('kolom', 'Pertama');
$v->addError('kolom', 'Kedua');
uji('addError: hanya pesan pertama yang disimpan', $v->getErrors()['kolom'] === 'Pertama');

// --- statusStok() (percabangan if...elseif...else) ---
uji('statusStok: 0 -> Habis', statusStok(0)['label'] === 'Habis');
uji('statusStok: 5 -> Menipis', statusStok(5)['label'] === 'Menipis');
uji('statusStok: 6 -> Tersedia', statusStok(6)['label'] === 'Tersedia');

echo "\nHasil: {$lulus} lulus, {$gagal} gagal\n";
exit($gagal > 0 ? 1 : 0);
