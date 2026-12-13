<?php
/**
 * File   : tambah_pengguna.php
 * Fungsi : Menambah pengguna baru (Create, FR-U.2).
 * Alur   : tampilkan form -> terima POST -> bersihkan -> validasi
 *          -> simpan -> notifikasi sukses -> kembali ke index.php.
 */
require_once __DIR__ . '/includes/init.php';

$model  = new Pengguna();
$data   = ['nama' => '', 'email' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Bersihkan input
    $data = Validator::sanitize($_POST, Pengguna::FIELDS);

    // 2. Validasi
    $errors = $model->validate($data);

    // 3. Simpan jika valid
    if (empty($errors)) {
        try {
            $model->create($data);
            Flash::set('success', 'Berhasil', 'Data pengguna berhasil ditambahkan.');
            redirect('index.php');
        } catch (PDOException $e) {
            $errors['umum'] = 'Data gagal disimpan. Silakan coba lagi.';
        }
    }

    // 4. Jika gagal, tampilkan pesan error dengan SweetAlert2
    Flash::set('error', 'Data tidak valid', $errors);
}

$pageTitle  = 'Tambah Pengguna';
$formAction = 'tambah_pengguna.php';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_pengguna.php';
require __DIR__ . '/includes/footer.php';
