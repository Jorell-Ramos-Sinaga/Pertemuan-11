-- 1. Buat Tabel User
CREATE TABLE user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir') NOT NULL
);

-- 2. Buat Tabel Pelanggan
CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- 3. Buat Tabel Layanan
CREATE TABLE layanan (
    id_layanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(50) NOT NULL,
    harga_per_kg DECIMAL(10,2) NOT NULL
);

-- 4. Buat Tabel Transaksi (Harus terakhir karena butuh Pelanggan & Layanan)
CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT,
    id_layanan INT,
    tanggal_masuk DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    berat DECIMAL(10,2) NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('Proses', 'Selesai', 'Diambil') DEFAULT 'Proses',
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
    FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
);

-- 5. Masukkan Data Awal
INSERT INTO user (username, password, role) VALUES 
('admin', 'admin123', 'admin'),
('kasir', 'kasir123', 'kasir');

INSERT INTO layanan (nama_layanan, harga_per_kg) VALUES 
('Cuci Kering', 6000), 
('Cuci Setrika', 8000), 
('Express', 12000);