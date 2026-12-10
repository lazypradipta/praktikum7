<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$daftar = $pdo->query("SELECT id, judul, penulis, penerbit, tahun, stok FROM buku ORDER BY judul ASC")->fetchAll();
$pesan  = $_SESSION["pesan"] ?? null;
unset($_SESSION["pesan"]);

$judulHalaman = "Daftar Buku";
require "includes/header.php";
?>
<h1>Daftar Buku</h1>

<?php if ($pesan): ?>
    <p class="alert"><?= e($pesan) ?></p>
<?php endif; ?>

<p class="muted">Total: <?= count($daftar) ?> judul buku.</p>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>No</th><th>Judul</th><th>Penulis</th><th>Penerbit</th>
            <th>Tahun</th><th>Stok</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$daftar): ?>
        <tr><td colspan="7" class="center">Belum ada data buku.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $b): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($b["judul"]) ?></td>
            <td><?= e($b["penulis"]) ?></td>
            <td><?= e($b["penerbit"]) ?></td>
            <td><?= e((string) $b["tahun"]) ?></td>
            <td>
                <?php if ((int) $b["stok"] === 0): ?>
                    <span class="badge habis">Habis</span>
                <?php else: ?>
                    <span class="badge ada"><?= e((string) $b["stok"]) ?></span>
                <?php endif; ?>
            </td>
            <td class="aksi">
                <a href="detail.php?id=<?= (int) $b["id"] ?>">Detail</a>
                <a href="edit.php?id=<?= (int) $b["id"] ?>">Edit</a>
                <form method="post" action="hapus.php" onsubmit="return confirm('Hapus buku ini?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $b["id"] ?>">
                    <button type="submit" class="link-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require "includes/footer.php"; ?>
