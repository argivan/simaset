<?php
/**
 * File   : includes/form_produk.php
 * Fungsi : Formulir produk yang dipakai bersama oleh halaman tambah & edit.
 * Variabel dari halaman pemanggil:
 *   $pageTitle (judul), $formAction (tujuan form),
 *   $data (isi kolom), $errors (pesan error per kolom).
 */
?>
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <a href="index.php" class="small text-decoration-none d-inline-block mb-2">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke daftar
        </a>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h1 class="h5 mb-0"><?= e($pageTitle) ?></h1>
            </div>
            <div class="card-body">
                <form action="<?= e($formAction) ?>" method="post">
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" id="nama_produk" name="nama_produk" maxlength="100" required
                               class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                               value="<?= e($data['nama_produk']) ?>" placeholder="Contoh: Macbook Pro 1 Tb">
                        <div class="invalid-feedback"><?= e($errors['nama_produk'] ?? '') ?></div>
                    </div>

                    <div class="row">
                        <div class="col-sm-7 mb-3">
                            <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="harga" name="harga" min="0" step="1" required
                                       class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                                       value="<?= e($data['harga']) ?>" placeholder="Contoh: 10000000">
                                <div class="invalid-feedback"><?= e($errors['harga'] ?? '') ?></div>
                            </div>
                        </div>
                        <div class="col-sm-5 mb-3">
                            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" id="stok" name="stok" min="0" step="1" required
                                   class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($data['stok']) ?>" placeholder="Contoh: 5">
                            <div class="invalid-feedback"><?= e($errors['stok'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
