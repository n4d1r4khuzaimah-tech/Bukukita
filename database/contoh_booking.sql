-- untuk uji coba sebelum halaman anggota jadi
INSERT INTO users(username,email,password,role) VALUES('Budi','budi@contoh.test','-','anggota');
INSERT INTO peminjaman(id_user,kode_booking) VALUES(LAST_INSERT_ID(),'BK001');
INSERT INTO detail_peminjaman(id_peminjaman,id_buku,jumlah) VALUES(LAST_INSERT_ID(),1,1);
