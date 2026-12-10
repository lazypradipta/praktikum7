<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$maxYear = (int) date("Y") + 1;
$errors  = [];
$data    = ["judul" => "", "penulis" => "", "penerbit" => "", "tahun" => "", "stok" => "0"];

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
        $st = $pdo->prepare(
            "INSERT INTO buku (judul, penulis, penerbit, tahun, stok)
             VALUES (:judul, :penulis, :penerbit, :tahun, :stok)"
        );
        $st->execute([
            "judul"    => $data["judul"],
            "penulis"  => $data["penulis"],
            "penerbit" => $data["penerbit"],
            "tahun"    => (int) $data["tahun"],
            "stok"     => (int) $data["stok"],
        ]);
        $_SESSION["pesan"] = "Buku berhasil ditambahkan.";
        header("Location: index.php");
        exit;
    }
}

$judulHalaman = "Tambah Buku";
$aksi         = "tambah.php";
$labelTombol  = "Simpan";
require "includes/header.php";
?>
<h1>Tambah Buku</h1>
<?php require "includes/form_buku.php"; ?>
<?php require "includes/footer.php"; ?>
