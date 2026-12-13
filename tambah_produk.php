<?php
/**
 * File   : tambah_produk.php
 * Fungsi : Menambah produk baru (Create, FR-P.2).
 * Alur   : tampilkan form -> terima POST -> bersihkan -> validasi
 *          -> simpan -> notifikasi sukses -> kembali ke index.php.
 */
require_once __DIR__ . '/includes/init.php';

$model  = new Produk();
$data   = ['nama_produk' => '', 'harga' => '', 'stok' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Bersihkan input
    $data = Validator::sanitize($_POST, Produk::FIELDS);

    // 2. Validasi
    $errors = $model->validate($data);

    // 3. Simpan jika valid
    if (empty($errors)) {
        try {
            $model->create($data);
            Flash::set('success', 'Berhasil', 'Data produk berhasil ditambahkan.');
            redirect('index.php');
        } catch (PDOException $e) {
            $errors['umum'] = 'Data gagal disimpan. Silakan coba lagi.';
        }
    }

    // 4. Jika gagal, tampilkan pesan error dengan SweetAlert2
    Flash::set('error', 'Data tidak valid', $errors);
}

$pageTitle  = 'Tambah Produk';
$formAction = 'tambah_produk.php';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_produk.php';
require __DIR__ . '/includes/footer.php';
