-- =====================================================
-- Inventory Management System - Struktur Database
-- =====================================================

CREATE DATABASE IF NOT EXISTS inventory_management
  CHARACTER SET utf8mb4          -- mendukung semua karakter (termasuk emoji)
  COLLATE utf8mb4_unicode_ci;

USE inventory_management;

-- Hapus tabel lama (urutan dari tabel "anak" ke tabel "induk")
-- supaya script ini aman dijalankan ulang saat belajar.
DROP TABLE IF EXISTS stock_transactions;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS suppliers;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- -----------------------------------------------------
-- 1. users : akun yang bisa login
-- -----------------------------------------------------
CREATE TABLE users (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100) NOT NULL,
  username    VARCHAR(50)  NOT NULL,
  password    VARCHAR(255) NOT NULL,              -- berisi HASH, bukan teks biasa
  role        ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)         -- username tidak boleh kembar
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 2. categories : kategori barang
-- -----------------------------------------------------
CREATE TABLE categories (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100) NOT NULL,
  description TEXT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 3. suppliers : pemasok barang
-- -----------------------------------------------------
CREATE TABLE suppliers (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(150) NOT NULL,
  contact_person VARCHAR(100) NULL,
  phone       VARCHAR(30)  NULL,
  email       VARCHAR(100) NULL,
  address     TEXT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 4. products : data barang
-- -----------------------------------------------------
CREATE TABLE products (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  code        VARCHAR(50)  NOT NULL,              -- kode barang, misal BRG-001
  name        VARCHAR(150) NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  supplier_id INT UNSIGNED NULL,                  -- boleh kosong
  unit        VARCHAR(20)  NOT NULL DEFAULT 'pcs',-- satuan: pcs, box, kg, dll
  price       DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock       INT UNSIGNED NOT NULL DEFAULT 0,    -- UNSIGNED = tidak bisa negatif
  min_stock   INT UNSIGNED NOT NULL DEFAULT 5,    -- batas stok menipis
  description TEXT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_code (code),
  -- RESTRICT: kategori yang masih dipakai barang tidak boleh dihapus
  CONSTRAINT fk_products_category FOREIGN KEY (category_id)
    REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  -- SET NULL: jika supplier dihapus, barang tetap ada (supplier jadi kosong)
  CONSTRAINT fk_products_supplier FOREIGN KEY (supplier_id)
    REFERENCES suppliers(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 5. stock_transactions : riwayat barang masuk/keluar
-- -----------------------------------------------------
CREATE TABLE stock_transactions (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id       INT UNSIGNED NOT NULL,
  user_id          INT UNSIGNED NOT NULL,         -- siapa yang mencatat
  type             ENUM('in','out') NOT NULL,     -- in = masuk, out = keluar
  quantity         INT UNSIGNED NOT NULL,         -- jumlah yang berubah
  stock_before     INT UNSIGNED NOT NULL,         -- stok sebelum transaksi
  stock_after      INT UNSIGNED NOT NULL,         -- stok sesudah transaksi
  note             VARCHAR(255) NULL,
  transaction_date DATE NOT NULL,
  created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_trx_date (transaction_date),            -- mempercepat filter tanggal
  CONSTRAINT fk_trx_product FOREIGN KEY (product_id)
    REFERENCES products(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_trx_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;