<?php
/**
 * File   : includes/footer.php
 * Fungsi : Bagian bawah halaman. Memuat JavaScript Bootstrap & SweetAlert2,
 *          menampilkan notifikasi flash, dan waktu muat halaman.
 */
$flash    = Flash::get();
$loadTime = (microtime(true) - APP_START) * 1000; // dalam milidetik
?>
</main>

<footer class="text-center text-body-secondary small py-4">
    &copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &middot;
    Waktu muat halaman: <span id="load-time"><?= number_format($loadTime, 2, ',', '.') ?></span> ms
</footer>

<script src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
<script src="assets/js/app.js"></script>

<?php if ($flash): ?>
<script>
    // Notifikasi dari server (sukses / gagal) ditampilkan dengan SweetAlert2
    showFlash(<?= json_encode($flash, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
</script>
<?php endif; ?>
</body>
</html>
