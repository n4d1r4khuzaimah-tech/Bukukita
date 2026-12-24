<?php
class Kategori {
    public function __construct(private Database $db) {}
    public function getAllKategori(): array { return $this->db->query('SELECT * FROM kategori')->fetchAll(); }
    public function tambahKategori(string $nama, string $deskripsi): void { $this->db->query('INSERT INTO kategori(nama_kategori,deskripsi) VALUES(?,?)', [$nama, $deskripsi]); }
    public function hapusKategori(int $id): void { $this->db->query('DELETE FROM kategori WHERE id_kategori=?', [$id]); }
}
