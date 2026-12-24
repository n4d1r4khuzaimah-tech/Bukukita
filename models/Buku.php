<?php
class Buku {
    public function __construct(private Database $db) {}
    public function getAll(): array {
        return $this->db->query('SELECT b.*, k.nama_kategori, r.nama_rak FROM buku b JOIN kategori k USING(id_kategori) LEFT JOIN rak_buku r USING(id_rak) ORDER BY judul')->fetchAll();
    }
    public function find(int $id): array|false { return $this->db->query('SELECT * FROM buku WHERE id_buku=?', [$id])->fetch(); }
    public function simpan(array $d, int $id = 0): void {
        $v = [$d['id_kategori'], $d['id_rak'] ?: null, $d['isbn'], $d['judul'], $d['penulis'], $d['penerbit'], $d['tahun_terbit'] ?: null, max(0, (int)$d['stok'])];
        $set = 'id_kategori=?, id_rak=?, isbn=?, judul=?, penulis=?, penerbit=?, tahun_terbit=?, stok=?';
        $id ? $this->db->query("UPDATE buku SET $set WHERE id_buku=?", [...$v, $id]) : $this->db->query("INSERT INTO buku SET $set", $v);
    }
    public function hapus(int $id): void { $this->db->query('DELETE FROM buku WHERE id_buku=?', [$id]); }
}
