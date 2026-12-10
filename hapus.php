<?php
require_once "koneksi.php";
require_once "includes/helper.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid()) {
    http_response_code(400);
    exit("Permintaan tidak valid.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    exit("ID buku tidak valid.");
}

$st = $pdo->prepare("DELETE FROM buku WHERE id = :id");
$st->execute(["id" => $id]);

$_SESSION["pesan"] = $st->rowCount() > 0 ? "Buku berhasil dihapus." : "Buku tidak ditemukan.";
header("Location: index.php");
exit;
