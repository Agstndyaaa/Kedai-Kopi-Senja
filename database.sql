-- INSTALASI BARU (database db_kedai masih kosong)
-- Jalankan di phpMyAdmin: klik db_kedai > tab SQL > Kirim
-- Jika db_kedai sudah berisi tabel dari versi sebelumnya, pakai upgrade_login.sql saja.

CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    kategori ENUM('Kopi','Non-Kopi','Makanan') NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Owner','Admin','Kasir') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(20) NOT NULL UNIQUE,
    nama_pelanggan VARCHAR(100) NOT NULL,
    total_bayar INT NOT NULL,
    tanggal_transaksi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    kasir_id INT NULL,
    FOREIGN KEY (kasir_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    menu_id INT NOT NULL,
    harga_satuan INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menus(id)
) ENGINE=InnoDB;

INSERT INTO menus (nama_menu, kategori, harga, stok) VALUES
('Kopi Susu Senja', 'Kopi', 18000, 50),
('Americano', 'Kopi', 15000, 50),
('Cappuccino', 'Kopi', 20000, 40),
('Teh Tarik', 'Non-Kopi', 12000, 40),
('Coklat Panas', 'Non-Kopi', 16000, 30),
('Roti Bakar Coklat', 'Makanan', 14000, 25),
('Nasi Goreng Senja', 'Makanan', 22000, 20);

-- Akun contoh: owner/owner123, admin/admin123, kasir/kasir123
INSERT INTO users (nama_lengkap, username, password, role) VALUES
('Pimpinan Kedai', 'owner', '$2y$10$Rxfa2wWsLOYDXluJXg4FGeBh75gm0pvPy8jFPB6WoyRxTQQdhLhj.', 'Owner'),
('Admin Kedai', 'admin', '$2y$10$6/ST1w5Zp0rvN6Ii3hOujeduhCFp.f91gxlc09R5z1C5iZs0j03yq', 'Admin'),
('Kasir Kedai', 'kasir', '$2y$10$pd1EHeEXzseuFkV5Zu1P1eUP4UEfek6I2U3KwB5zP5svArGZjEW56', 'Kasir');
