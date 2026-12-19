CREATE DATABASE IF NOT EXISTS roomrent;
USE roomrent;
CREATE TABLE users(id_user INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50) UNIQUE NOT NULL,nama VARCHAR(100),no_hp VARCHAR(20),alamat TEXT,foto VARCHAR(255),password VARCHAR(255) NOT NULL,role ENUM('admin','penyewa') DEFAULT 'penyewa');
CREATE TABLE kamar(id_kamar INT AUTO_INCREMENT PRIMARY KEY,nama_kamar VARCHAR(50) NOT NULL,harga INT NOT NULL,status ENUM('tersedia','terisi') DEFAULT 'tersedia',deskripsi TEXT,foto VARCHAR(255));
CREATE TABLE fasilitas(id_fasilitas INT AUTO_INCREMENT PRIMARY KEY,nama_fasilitas VARCHAR(50) NOT NULL);
CREATE TABLE kamar_fasilitas(id_kamar INT,id_fasilitas INT,PRIMARY KEY(id_kamar,id_fasilitas),FOREIGN KEY(id_kamar) REFERENCES kamar(id_kamar) ON DELETE CASCADE,FOREIGN KEY(id_fasilitas) REFERENCES fasilitas(id_fasilitas) ON DELETE CASCADE);
CREATE TABLE pesanan(id_pesanan INT AUTO_INCREMENT PRIMARY KEY,id_user INT,id_kamar INT,tgl_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,tgl_mulai DATE,durasi INT,catatan TEXT,status ENUM('menunggu','disetujui','ditolak') DEFAULT 'menunggu',FOREIGN KEY(id_user) REFERENCES users(id_user) ON DELETE CASCADE,FOREIGN KEY(id_kamar) REFERENCES kamar(id_kamar) ON DELETE CASCADE);
CREATE TABLE tagihan(id_tagihan INT AUTO_INCREMENT PRIMARY KEY,id_pesanan INT,periode VARCHAR(20),jatuh_tempo DATE,jumlah INT,status ENUM('belum','menunggu','lunas') DEFAULT 'belum',FOREIGN KEY(id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE);
CREATE TABLE pembayaran(id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,id_tagihan INT,metode VARCHAR(30),tgl_bayar DATE,bukti VARCHAR(255),status ENUM('menunggu','lunas','ditolak') DEFAULT 'menunggu',FOREIGN KEY(id_tagihan) REFERENCES tagihan(id_tagihan) ON DELETE CASCADE);
CREATE TABLE rekening(id INT PRIMARY KEY,bank VARCHAR(30),no_rekening VARCHAR(30),atas_nama VARCHAR(60));
INSERT INTO fasilitas(nama_fasilitas) VALUES('WiFi'),('AC'),('KM Dalam');
INSERT INTO rekening VALUES(1,'BRI','1234567890','Pemilik Kos');
INSERT INTO users(username,nama,no_hp,alamat,password,role) VALUES
('admin','Admin Kos','081200000000','Padang','$2y$10$9dwoqv52KNmQ1POr9tKFKeFRWazJKUMqSvc285wX.s5DytsohMBqq','admin'),
('rhea','Rhea','081311112222','Padang','$2y$10$C/8xktIPgqqe3DoYhol7GufuvDJWn4tIzsVN6l4aom0DtlxYWnNIS','penyewa');
INSERT INTO kamar(nama_kamar,harga,status,deskripsi) VALUES
('Kamar 101',800000,'tersedia','Kamar nyaman lantai 1, dekat dapur bersama.'),
('Kamar 102',950000,'tersedia','Kamar luas dengan jendela besar.'),
('Kamar 201',1200000,'terisi','Kamar lantai 2 dengan balkon.');
INSERT INTO kamar_fasilitas VALUES(1,1),(2,1),(2,2),(3,1),(3,2),(3,3);
