-- UPGRADE untuk database db_kedai yang SUDAH ADA (data lama tetap aman)
-- Jalankan di phpMyAdmin: klik db_kedai > tab SQL > Kirim

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Owner','Admin','Kasir') NOT NULL
) ENGINE=InnoDB;

-- Akun contoh: owner/owner123, admin/admin123, kasir/kasir123
INSERT INTO users (nama_lengkap, username, password, role) VALUES
('Pimpinan Kedai', 'owner', '$2y$10$Rxfa2wWsLOYDXluJXg4FGeBh75gm0pvPy8jFPB6WoyRxTQQdhLhj.', 'Owner'),
('Admin Kedai', 'admin', '$2y$10$6/ST1w5Zp0rvN6Ii3hOujeduhCFp.f91gxlc09R5z1C5iZs0j03yq', 'Admin'),
('Kasir Kedai', 'kasir', '$2y$10$pd1EHeEXzseuFkV5Zu1P1eUP4UEfek6I2U3KwB5zP5svArGZjEW56', 'Kasir');

-- Catat kasir pada tiap transaksi (nota lama dibiarkan kosong)
ALTER TABLE transaksi
    ADD kasir_id INT NULL,
    ADD CONSTRAINT fk_transaksi_kasir FOREIGN KEY (kasir_id) REFERENCES users(id);
