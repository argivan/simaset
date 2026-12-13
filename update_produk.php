<?php
/**
 * File   : update_produk.php?id=...
 * Fungsi : Melihat dan mengubah data produk (Update, FR-P.3).
 * Alur   : cek ID -> ambil data lama -> tampilkan form -> terima POST
 *          -> bersihkan -> validasi -> simpan -> notifikasi -> index.php.
 */
require_once __DIR__ . '/includes/init.php';

$model = new Produk();

// 1. ID harus angka positif
$id = getIdFromUrl();
if ($id === null) {
    Flash::set('error', 'Gagal', 'ID produk tidak valid.');
    redirect('index.php');
}

// 2. Data harus ada di database
$produk = $model->getById($id);
if ($produk === null) {
    Flash::set('error', 'Data tidak ditemukan', "Produk dengan ID {$id} tidak ditemukan.");
    redirect('index.php');
}

$data = [
    'nama_produk' => $produk['nama_produk'],
    'harga'       => (string) $produk['harga'],
    'stok'        => (string) $produk['stok'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 3. Bersihkan & validasi
    $data   = Validator::sanitize($_POST, Produk::FIELDS);
    $errors = $model->validate($data, $id);

    // 4. Simpan jika valid
    if (empty($errors)) {
        try {
            $model->update($id, $data);
            Flash::set('success', 'Berhasil', 'Data produk berhasil diperbarui.');
            redirect('index.php');
        } catch (PDOException $e) {
            $errors['umum'] = 'Data gagal diperbarui. Silakan coba lagi.';
        }
    }

    Flash::set('error', 'Data tidak valid', $errors);
}

$pageTitle  = 'Edit Produk';
$formAction = "update_produk.php?id={$id}";

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_produk.php';
require __DIR__ . '/includes/footer.php';
