<?php
class DetailPeminjaman {
    public function __construct(private Database $db) {}
    public function getDetailByPeminjaman(int $id): array { return $this->db->query('SELECT * FROM detail_peminjaman WHERE id_peminjaman=?', [$id])->fetchAll(); }
}
