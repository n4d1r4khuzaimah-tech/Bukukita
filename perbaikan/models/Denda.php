<?php
class Denda {
    public function __construct(private Database $db) {}
    public function simpanDenda(int $idPengembalian, int $hari, int $total): void {
        $this->db->query("INSERT INTO denda(id_pengembalian,hari_telat,jumlah_denda,status_bayar) VALUES(?,?,?,'Lunas')", [$idPengembalian, $hari, $total]);
    }
}
