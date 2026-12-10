<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    exit("ID buku tidak valid.");
}

$st = $pdo->prepare("SELECT * FROM buku WHERE id = :id");
$st->execute(["id" => $id]);
$b = $st->fetch();

$judulHalaman = $b ? $b["judul"] : "Tidak ditemukan";
require "includes/header.php";
?>
<?php if (!$b): ?>
    <p class="alert">Buku tidak ditemukan.</p>
<?php else: ?>
    <h1><?= e($b["judul"]) ?></h1>
    <div class="card">
        <dl>
            <dt>Penulis</dt>  <dd><?= e($b["penulis"]) ?></dd>
            <dt>Penerbit</dt> <dd><?= e($b["penerbit"]) ?></dd>
            <dt>Tahun Terbit</dt> <dd><?= e((string) $b["tahun"]) ?></dd>
            <dt>Stok</dt> <dd><?= (int) $b["stok"] === 0 ? "Habis" : e((string) $b["stok"]) ?></dd>
        </dl>
        <a class="btn" href="edit.php?id=<?= (int) $b["id"] ?>">Edit</a>
    </div>
<?php endif; ?>
<p><a href="index.php">&larr; Kembali ke daftar</a></p>
<?php require "includes/footer.php"; ?>
