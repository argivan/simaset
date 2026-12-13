<?php
/**
 * File   : update_pengguna.php?id=...
 * Fungsi : Melihat dan mengubah data pengguna (Update, FR-U.3).
 * Alur   : cek ID -> ambil data lama -> tampilkan form -> terima POST
 *          -> bersihkan -> validasi -> simpan -> notifikasi -> index.php.
 */
require_once __DIR__ . '/includes/init.php';

$model = new Pengguna();

// 1. ID harus angka positif
$id = getIdFromUrl();
if ($id === null) {
    Flash::set('error', 'Gagal', 'ID pengguna tidak valid.');
    redirect('index.php');
}

// 2. Data harus ada di database
$pengguna = $model->getById($id);
if ($pengguna === null) {
    Flash::set('error', 'Data tidak ditemukan', "Pengguna dengan ID {$id} tidak ditemukan.");
    redirect('index.php');
}

$data   = ['nama' => $pengguna['nama'], 'email' => $pengguna['email']];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 3. Bersihkan & validasi (email boleh sama dengan miliknya sendiri)
    $data   = Validator::sanitize($_POST, Pengguna::FIELDS);
    $errors = $model->validate($data, $id);

    // 4. Simpan jika valid
    if (empty($errors)) {
        try {
            $model->update($id, $data);
            Flash::set('success', 'Berhasil', 'Data pengguna berhasil diperbarui.');
            redirect('index.php');
        } catch (PDOException $e) {
            $errors['umum'] = 'Data gagal diperbarui. Silakan coba lagi.';
        }
    }

    Flash::set('error', 'Data tidak valid', $errors);
}

$pageTitle  = 'Edit Pengguna';
$formAction = "update_pengguna.php?id={$id}";

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_pengguna.php';
require __DIR__ . '/includes/footer.php';
