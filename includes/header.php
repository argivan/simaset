<?php
/**
 * File   : includes/header.php
 * Fungsi : Bagian atas halaman (head HTML, CSS Bootstrap 5, bilah atas).
 * Variabel: $pageTitle (judul halaman) diisi oleh halaman pemanggil.
 */
$pageTitle = $pageTitle ?? 'Beranda';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>

    <!-- Bootstrap 5 & ikon (disimpan lokal, tetap jalan tanpa internet) -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/vendor/inter/inter.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body class="bg-body-tertiary">

<nav class="navbar bg-white border-bottom py-2">
    <div class="container-fluid container-xl">
        <a class="navbar-brand fw-semibold fs-6 mb-0" href="index.php">
            <i class="bi bi-box-seam text-primary" aria-hidden="true"></i> <?= e(APP_NAME) ?>
        </a>
    </div>
</nav>

<main class="container-fluid container-xl py-4">
