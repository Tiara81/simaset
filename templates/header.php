<?php
$halaman = $halaman ?? '';
$judul   = $judul ?? 'SIMASET';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-simaset mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>index.php?page=dashboard">
            <i class="bi bi-box-seam-fill me-2"></i>SIMASET
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $halaman === 'dashboard' ? 'active fw-bold' : '' ?>"
                        href="<?= BASE_URL ?>index.php?page=dashboard">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $halaman === 'pengguna' ? 'active fw-bold' : '' ?>"
                       href="<?= BASE_URL ?>index.php?page=pengguna">
                        <i class="bi bi-people-fill me-1"></i> Pengguna
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $halaman === 'produk' ? 'active fw-bold' : '' ?>"
                       href="<?= BASE_URL ?>index.php?page=produk">
                        <i class="bi bi-bag-fill me-1"></i> Produk
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">