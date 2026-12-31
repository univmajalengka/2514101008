CREATE DATABASE IF NOT EXISTS wisata_ciburuy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wisata_ciburuy;
CREATE TABLE IF NOT EXISTS paket_wisata (id INT AUTO_INCREMENT PRIMARY KEY,nama_paket VARCHAR(120) NOT NULL,deskripsi TEXT NOT NULL,gambar VARCHAR(190) NOT NULL DEFAULT 'situ-ciburuy.jpg',youtube VARCHAR(255) DEFAULT NULL,aktif TINYINT(1) NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS pemesanan (id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(100) NOT NULL,telepon VARCHAR(20) NOT NULL,paket_id INT NOT NULL,tanggal_pesan DATE NOT NULL,jumlah_hari INT NOT NULL,penginapan TINYINT(1) NOT NULL DEFAULT 0,transportasi TINYINT(1) NOT NULL DEFAULT 0,makanan TINYINT(1) NOT NULL DEFAULT 0,jumlah_peserta INT NOT NULL,harga_paket INT NOT NULL,total_tagihan BIGINT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,CONSTRAINT fk_pemesanan_paket FOREIGN KEY(paket_id) REFERENCES paket_wisata(id) ON UPDATE CASCADE ON DELETE RESTRICT);
INSERT INTO paket_wisata(nama_paket,deskripsi,gambar,youtube) VALUES
('Paket Jelajah Danau','Menikmati pemandangan Situ Ciburuy dari atas perahu wisata. Aktivitas: naik perahu.','situ-ciburuy.jpg','https://www.youtube.com/'),
('Paket Rekreasi Keluarga','Menghabiskan waktu bersama keluarga, menikmati danau, dan berfoto. Aktivitas: rekreasi.','rekreasi.jpg','https://www.youtube.com/'),
('Paket Santai Tepi Danau','Berjalan santai di sekitar danau sambil menikmati suasana kawasan wisata. Aktivitas: jalan santai.','tepi-danau.jpg','https://www.youtube.com/'),
('Paket Fotografi','Mengabadikan pemandangan dan momen liburan di kawasan Situ Ciburuy. Aktivitas: foto wisata.','fotografi.jpg','https://www.youtube.com/');
