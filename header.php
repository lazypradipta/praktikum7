<?php /* Memerlukan variabel $judulHalaman sebelum di-include */ ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?> | <?= e(NAMA_SITUS) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="wrap">
        <a class="brand" href="index.php">📚 <?= e(NAMA_SITUS) ?></a>
        <nav>
            <a href="index.php">Daftar</a>
            <a href="cari.php">Cari</a>
            <a href="tambah.php">Tambah Buku</a>
        </nav>
    </div>
</header>
<main class="wrap">
