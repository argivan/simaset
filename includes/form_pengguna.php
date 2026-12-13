<?php
/**
 * File   : includes/form_pengguna.php
 * Fungsi : Formulir pengguna yang dipakai bersama oleh halaman tambah & edit.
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
                        <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama" maxlength="100" required
                               class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                               value="<?= e($data['nama']) ?>" placeholder="Contoh: Wawan">
                        <div class="invalid-feedback"><?= e($errors['nama'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" maxlength="100" required
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                               value="<?= e($data['email']) ?>" placeholder="Contoh: wawan@ipwija.ac.id">
                        <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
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
