-- =====================================================================
-- SIMASET - Sistem Manajemen Multi-Tabel Sederhana
-- File   : database/simaset.sql
-- Fungsi : Membuat database, tabel pengguna & produk, serta data contoh.
-- Cara   : Import lewat phpMyAdmin (tab Import) atau HeidiSQL di Laragon.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS simaset
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE simaset;

-- ---------------------------------------------------------------------
-- Tabel pengguna (SRS Bab 5 no. 1)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS pengguna;
CREATE TABLE pengguna (
    id_pengguna INT          NOT NULL AUTO_INCREMENT,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_pengguna),
    UNIQUE KEY uk_pengguna_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel produk (SRS Bab 5 no. 2)
-- CHECK menjaga harga & stok tidak negatif di level database
-- (lapisan kedua setelah validasi di PHP).
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS produk;
CREATE TABLE produk (
    id_produk   INT          NOT NULL AUTO_INCREMENT,
    nama_produk VARCHAR(100) NOT NULL,
    harga       INT          NOT NULL,
    stok        INT          NOT NULL,
    PRIMARY KEY (id_produk),
    CONSTRAINT chk_produk_harga CHECK (harga >= 0),
    CONSTRAINT chk_produk_stok  CHECK (stok >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Data contoh
-- ---------------------------------------------------------------------
INSERT INTO pengguna (nama, email) VALUES
    ('Andi Pratama', 'andi@ipwija.ac.id'),
    ('Siti Rahma',   'siti@ipwija.ac.id');

INSERT INTO produk (nama_produk, harga, stok) VALUES
    ('Printer HP LaserJet P1102w', 2150000, 4),
    ('Toner HP 85A',                350000, 12),
    ('Drum Unit Brother DR-2255',   480000, 0);
