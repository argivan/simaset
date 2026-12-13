<?php
/**
 * File   : delete.php
 * Fungsi : Menghapus data pengguna atau produk (Delete, FR-U.4, FR-P.4).
 *          Hanya menerima POST dari tombol Hapus (setelah konfirmasi SweetAlert2).
 * Keamanan:
 *   - Nama tabel dicocokkan dengan switch (whitelist), karena nama tabel
 *     tidak bisa dikirim lewat prepared statement.
 *   - ID harus bilangan bulat positif.
 */
require_once __DIR__ . '/includes/init.php';

// 1. Tolak akses langsung lewat URL (GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Flash::set('error', 'Akses tidak valid', 'Data hanya bisa dihapus melalui tombol Hapus.');
    redirect('index.php');
}

// 2. Ambil parameter table & id
$table = isset($_POST['table']) && is_string($_POST['table']) ? $_POST['table'] : '';
$id    = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

// 3. Pilih model sesuai nama tabel (whitelist dengan switch).
//    Nama tabel di luar daftar langsung ditolak.
switch ($table) {
    case 'pengguna':
        $model = new Pengguna();
        $label = 'Pengguna';
        break;
    case 'produk':
        $model = new Produk();
        $label = 'Produk';
        break;
    default:
        $model = null;
        $label = '';
}

if ($model === null || $id === false) {
    Flash::set('error', 'Gagal', 'Parameter tabel atau ID tidak valid.');
    redirect('index.php');
}

// 4. Hapus data
try {
    if ($model->delete($id)) {
        Flash::set('success', 'Terhapus', "Data {$label} berhasil dihapus.");
    } else {
        Flash::set('error', 'Data tidak ditemukan', "Data {$label} sudah tidak ada.");
    }
} catch (PDOException $e) {
    Flash::set('error', 'Gagal', "Data {$label} gagal dihapus.");
}

redirect('index.php');
