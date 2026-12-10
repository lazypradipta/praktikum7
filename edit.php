<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT)
   ?? filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    exit("ID buku tidak valid.");
}

$st = $pdo->prepare("SELECT * FROM buku WHERE id = :id");
$st->execute(["id" => $id]);
$buku = $st->fetch();
if (!$buku) {
    exit("Buku tidak ditemukan.");
}

$maxYear = (int) date("Y") + 1;
$errors  = [];
$data    = [
    "judul"    => $buku["judul"],
    "penulis"  => $buku["penulis"],
    "penerbit" => $buku["penerbit"],
    "tahun"    => (string) $buku["tahun"],
    "stok"     => (string) $buku["stok"],
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_valid()) {
        exit("Permintaan tidak valid (token CSRF salah).");
    }
    foreach ($data as $k => $_) {
        $data[$k] = trim($_POST[$k] ?? "");
    }
    if ($data["stok"] === "") {
        $data["stok"] = "0";
    }

    $errors = validasi_buku($data, $maxYear);

    if (!$errors) {
        $up = $pdo->prepare(
            "UPDATE buku SET judul = :judul, penulis = :penulis, penerbit = :penerbit,
                             tahun = :tahun, stok = :stok WHERE id = :id"
        );
        $up->execute([
            "judul"    => $data["judul"],
            "penulis"  => $data["penulis"],
            "penerbit" => $data["penerbit"],
            "tahun"    => (int) $data["tahun"],
            "stok"     => (int) $data["stok"],
            "id"       => $id,
        ]);
        $_SESSION["pesan"] = "Data buku berhasil diperbarui.";
        header("Location: index.php");
        exit;
    }
}

$judulHalaman = "Edit Buku";
$aksi         = "edit.php?id=" . $id;
$labelTombol  = "Perbarui";
require "includes/header.php";
?>
<h1>Edit Buku</h1>
<?php require "includes/form_buku.php"; ?>
<?php require "includes/footer.php"; ?>
