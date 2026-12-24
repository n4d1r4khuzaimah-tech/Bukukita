-- Jalankan di db_perpustakaan. Buat kategori & rak dulu, baru import basdat_buku.sql
CREATE TABLE IF NOT EXISTS kategori(id_kategori INT AUTO_INCREMENT PRIMARY KEY, nama_kategori VARCHAR(100) NOT NULL);
CREATE TABLE IF NOT EXISTS rak_buku(id_rak INT AUTO_INCREMENT PRIMARY KEY, nama_rak VARCHAR(100) NOT NULL);
INSERT IGNORE INTO kategori VALUES (1,'Sastra'),(2,'Novel'),(3,'Fiksi'),(4,'Sejarah');
INSERT IGNORE INTO rak_buku VALUES (1,'Rak A'),(2,'Rak B'),(3,'Rak C');
CREATE TABLE IF NOT EXISTS users(id_user INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role ENUM('anggota','pustakawan') NOT NULL);
CREATE TABLE IF NOT EXISTS peminjaman(id_peminjaman INT AUTO_INCREMENT PRIMARY KEY, id_user INT NOT NULL, kode_booking VARCHAR(20) NOT NULL UNIQUE, tanggal_pinjam DATE, tanggal_jatuh_tempo DATE, status ENUM('booking','dipinjam','kembali') NOT NULL DEFAULT 'booking', FOREIGN KEY(id_user) REFERENCES users(id_user));
CREATE TABLE IF NOT EXISTS detail_peminjaman(id_detail INT AUTO_INCREMENT PRIMARY KEY, id_peminjaman INT NOT NULL, id_buku INT NOT NULL, jumlah INT NOT NULL DEFAULT 1, FOREIGN KEY(id_peminjaman) REFERENCES peminjaman(id_peminjaman), FOREIGN KEY(id_buku) REFERENCES buku(id_buku));
CREATE TABLE IF NOT EXISTS pengembalian(id_pengembalian INT AUTO_INCREMENT PRIMARY KEY, id_peminjaman INT NOT NULL UNIQUE, tanggal_kembali DATE NOT NULL, FOREIGN KEY(id_peminjaman) REFERENCES peminjaman(id_peminjaman));
CREATE TABLE IF NOT EXISTS denda(id_denda INT AUTO_INCREMENT PRIMARY KEY, id_pengembalian INT NOT NULL, hari_telat INT NOT NULL, jumlah_denda INT NOT NULL, status_bayar VARCHAR(20) NOT NULL, FOREIGN KEY(id_pengembalian) REFERENCES pengembalian(id_pengembalian));
