-- import sekali ke db_perpustakaan (hanya menambah)
CREATE TABLE IF NOT EXISTS anggota(id_anggota INT AUTO_INCREMENT PRIMARY KEY, id_user INT NOT NULL UNIQUE, alamat VARCHAR(255), no_hp VARCHAR(20), tanggal_daftar DATE NOT NULL, FOREIGN KEY(id_user) REFERENCES users(id_user));
ALTER TABLE kategori ADD COLUMN IF NOT EXISTS deskripsi VARCHAR(255);
ALTER TABLE rak_buku ADD COLUMN IF NOT EXISTS lokasi_rak VARCHAR(100), ADD COLUMN IF NOT EXISTS keterangan VARCHAR(255);
ALTER TABLE pengembalian ADD COLUMN IF NOT EXISTS kondisi_buku VARCHAR(20) NOT NULL DEFAULT 'Baik';
