<?php
class RakBuku {
    public function __construct(private Database $db) {}
    public function getAllRak(): array { return $this->db->query('SELECT * FROM rak_buku')->fetchAll(); }
    public function tambahRak(string $nama, string $lokasi, string $ket): void { $this->db->query('INSERT INTO rak_buku(nama_rak,lokasi_rak,keterangan) VALUES(?,?,?)', [$nama, $lokasi, $ket]); }
    public function hapusRak(int $id): void { $this->db->query('DELETE FROM rak_buku WHERE id_rak=?', [$id]); }
}
