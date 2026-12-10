CREATE DATABASE IF NOT EXISTS katalog_buku
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE katalog_buku;

CREATE TABLE IF NOT EXISTS buku (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    judul     VARCHAR(200) NOT NULL,
    penulis   VARCHAR(120) NOT NULL,
    penerbit  VARCHAR(120) NOT NULL,
    tahun     SMALLINT UNSIGNED NOT NULL,
    stok      INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO buku (judul, penulis, penerbit, tahun, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 6),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 3),
('Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 0);
