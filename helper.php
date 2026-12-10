<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const NAMA_SITUS = "Perpustakaan Mini";   // GANTI dengan nama situsmu

function e(?string $teks): string
{
    return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}

function csrf_token(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_POST["csrf"], $_SESSION["csrf"])
        && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}

/**
 * Validasi input buku. Mengembalikan array error (kosong jika valid).
 */
function validasi_buku(array $d, int $maxYear): array
{
    $errors = [];

    if ($d["judul"] === "") {
        $errors["judul"] = "Judul wajib diisi.";
    } elseif (mb_strlen($d["judul"]) > 200) {
        $errors["judul"] = "Judul maksimal 200 karakter.";
    }

    if ($d["penulis"] === "") {
        $errors["penulis"] = "Penulis wajib diisi.";
    } elseif (mb_strlen($d["penulis"]) > 120) {
        $errors["penulis"] = "Penulis maksimal 120 karakter.";
    }

    if ($d["penerbit"] === "") {
        $errors["penerbit"] = "Penerbit wajib diisi.";
    } elseif (mb_strlen($d["penerbit"]) > 120) {
        $errors["penerbit"] = "Penerbit maksimal 120 karakter.";
    }

    if (!preg_match('/^\d{4}$/', $d["tahun"]) || (int) $d["tahun"] < 1900 || (int) $d["tahun"] > $maxYear) {
        $errors["tahun"] = "Tahun harus 4 digit antara 1900 sampai $maxYear.";
    }

    if (!preg_match('/^\d{1,6}$/', $d["stok"])) {
        $errors["stok"] = "Stok harus bilangan bulat 0 sampai 999999.";
    }

    return $errors;
}
