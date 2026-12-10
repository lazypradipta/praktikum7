<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$kata  = trim($_GET["q"] ?? "");
$hasil = [];

if ($kata !== "") {
    // Escape karakter khusus LIKE agar % dan _ dianggap teks biasa
    $aman = addcslashes($kata, "\\%_");
    $st = $pdo->prepare(
        "SELECT id, judul, penulis, tahun FROM buku
         WHERE judul LIKE :q1 OR penulis LIKE :q2
         ORDER BY judul ASC"
    );
    $st->execute(["q1" => "%$aman%", "q2" => "%$aman%"]);
    $hasil = $st->fetchAll();
}

$judulHalaman = "Cari Buku";
require "includes/header.php";
?>
<h1>Cari Buku</h1>
<form method="get" action="cari.php" class="card searchbar">
    <input type="text" name="q" value="<?= e($kata) ?>" placeholder="Judul atau nama penulis...">
    <button type="submit" class="btn">Cari</button>
</form>

<?php if ($kata !== ""): ?>
    <p class="muted">Hasil untuk "<strong><?= e($kata) ?></strong>": <?= count($hasil) ?> buku ditemukan.</p>
    <ul class="hasil">
        <?php foreach ($hasil as $b): ?>
            <li>
                <a href="detail.php?id=<?= (int) $b["id"] ?>"><?= e($b["judul"]) ?></a>
                &mdash; <?= e($b["penulis"]) ?> (<?= e((string) $b["tahun"]) ?>)
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require "includes/footer.php"; ?>
