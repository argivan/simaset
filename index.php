<?php
/**
 * File   : index.php
 * Fungsi : Halaman utama. Menampilkan tabel Pengguna dan Produk (Read),
 *          tombol Tambah, Edit, dan Hapus (FR-U.1, FR-P.1).
 */
require_once __DIR__ . '/includes/init.php';

$daftarPengguna = (new Pengguna())->getAll();
$daftarProduk   = (new Produk())->getAll();

$pageTitle = 'Beranda';
require __DIR__ . '/includes/header.php';
?>

<div class="mb-3">
    <h1 class="h3 fw-medium mb-1">Manajemen Data</h1>
    <p class="text-body-secondary mb-0">Kelola data pengguna dan produk.</p>
</div>

<div class="card shadow-sm border-0">
    <!-- Tab: Pengguna / Produk -->
    <ul class="nav nav-underline border-bottom px-3" id="tab-data" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-pengguna" data-bs-toggle="tab" data-bs-target="#panel-pengguna"
                    type="button" role="tab" aria-controls="panel-pengguna" aria-selected="true">
                Pengguna <span class="badge rounded-pill text-bg-light border ms-1"><?= count($daftarPengguna) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-produk" data-bs-toggle="tab" data-bs-target="#panel-produk"
                    type="button" role="tab" aria-controls="panel-produk" aria-selected="false">
                Produk <span class="badge rounded-pill text-bg-light border ms-1"><?= count($daftarProduk) ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <!-- ============ TABEL PENGGUNA ============ -->
        <div class="tab-pane fade show active" id="panel-pengguna" role="tabpanel" aria-labelledby="tab-pengguna" tabindex="0">
            <div class="d-flex flex-wrap gap-2 justify-content-between p-3">
                <input type="search" class="form-control cari" data-tabel="#tbody-pengguna"
                       placeholder="Cari nama atau email" aria-label="Cari pengguna">
                <a href="tambah_pengguna.php" class="btn btn-primary">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Pengguna
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="d-none d-sm-table-cell">ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-pengguna">
                    <?php if (empty($daftarPengguna)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-body-secondary py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2" aria-hidden="true"></i>
                                <p class="mb-3">Tidak ada data pengguna.</p>
                                <a href="tambah_pengguna.php" class="btn btn-primary btn-sm">Tambah Pengguna</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarPengguna as $pengguna): ?>
                        <tr data-baris>
                            <td class="d-none d-sm-table-cell"><?= (int) $pengguna['id_pengguna'] ?></td>
                            <td><?= e($pengguna['nama']) ?></td>
                            <td class="text-break"><?= e($pengguna['email']) ?></td>
                        <td>
                            <div class="d-flex flex-column flex-sm-row gap-1 justify-content-end">
                                <a href="update_pengguna.php?id=<?= (int) $pengguna['id_pengguna'] ?>"
                                   class="btn btn-sm btn-outline-secondary" aria-label="Edit <?= e($pengguna['nama']) ?>">Edit</a>
                                <form action="delete.php" method="post" class="form-hapus"
                                      data-nama="<?= e($pengguna['nama']) ?>">
                                    <input type="hidden" name="table" value="pengguna">
                                    <input type="hidden" name="id" value="<?= (int) $pengguna['id_pengguna'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                            aria-label="Hapus <?= e($pengguna['nama']) ?>">Hapus</button>
                                </form>
                            </div>
                        </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="tidak-cocok d-none">
                            <td colspan="4" class="text-center text-body-secondary py-4">Tidak ada data yang cocok.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ============ TABEL PRODUK ============ -->
        <div class="tab-pane fade" id="panel-produk" role="tabpanel" aria-labelledby="tab-produk" tabindex="0">
            <div class="d-flex flex-wrap gap-2 justify-content-between p-3">
                <input type="search" class="form-control cari" data-tabel="#tbody-produk"
                       placeholder="Cari nama produk" aria-label="Cari produk">
                <a href="tambah_produk.php" class="btn btn-primary">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Produk
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="d-none d-sm-table-cell">ID</th>
                            <th>Nama Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-produk">
                    <?php if (empty($daftarProduk)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2" aria-hidden="true"></i>
                                <p class="mb-3">Tidak ada data produk.</p>
                                <a href="tambah_produk.php" class="btn btn-primary btn-sm">Tambah Produk</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarProduk as $produk): ?>
                        <?php
                        $status = statusStok((int) $produk['stok']);
                        // Warna lembut Bootstrap sesuai label status stok
                        $warnaBadge = [
                            'Habis'    => 'bg-danger-subtle text-danger-emphasis',
                            'Menipis'  => 'bg-warning-subtle text-warning-emphasis',
                            'Tersedia' => 'bg-success-subtle text-success-emphasis',
                        ][$status['label']];
                        ?>
                        <tr data-baris>
                            <td class="d-none d-sm-table-cell"><?= (int) $produk['id_produk'] ?></td>
                            <td><?= e($produk['nama_produk']) ?></td>
                            <td class="text-end text-nowrap angka"><?= rupiah((int) $produk['harga']) ?></td>
                            <td class="text-end angka">
                                <?= (int) $produk['stok'] ?><br class="d-sm-none">
                                <span class="badge rounded-pill <?= $warnaBadge ?> ms-sm-1"><?= $status['label'] ?></span>
                            </td>
                        <td>
                            <div class="d-flex flex-column flex-sm-row gap-1 justify-content-end">
                                <a href="update_produk.php?id=<?= (int) $produk['id_produk'] ?>"
                                   class="btn btn-sm btn-outline-secondary" aria-label="Edit <?= e($produk['nama_produk']) ?>">Edit</a>
                                <form action="delete.php" method="post" class="form-hapus"
                                      data-nama="<?= e($produk['nama_produk']) ?>">
                                    <input type="hidden" name="table" value="produk">
                                    <input type="hidden" name="id" value="<?= (int) $produk['id_produk'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                            aria-label="Hapus <?= e($produk['nama_produk']) ?>">Hapus</button>
                                </form>
                            </div>
                        </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="tidak-cocok d-none">
                            <td colspan="5" class="text-center text-body-secondary py-4">Tidak ada data yang cocok.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
