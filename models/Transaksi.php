<?php
require_once __DIR__.'/LogAktivitas.php';
require_once __DIR__.'/DetailPeminjaman.php';
require_once __DIR__.'/Denda.php';
interface TransaksiInterface { public function prosesTransaksi(int $id): void; public function hitungTotal(int $hari): int; }

abstract class Transaksi implements TransaksiInterface {
    const TARIF = 2000;
    public function __construct(protected Database $db) {}
    public function hitungTotal(int $hari): int { return max(0, $hari) * self::TARIF; }
    protected function detail(int $id): array { return (new DetailPeminjaman($this->db))->getDetailByPeminjaman($id); }
    // semua langkah berhasil, atau semua dibatalkan
    public function prosesTransaksi(int $id): void {
        $c = $this->db->getConnection(); $c->beginTransaction();
        try { $this->jalankan($id);
            $kode = $this->db->query('SELECT kode_booking FROM peminjaman WHERE id_peminjaman=?', [$id])->fetchColumn();
            (new LogAktivitas($this->db))->catat($_SESSION['admin'] ?? 'Sistem', ($this instanceof Peminjaman ? 'Verifikasi peminjaman ' : 'Pengembalian ').$kode);
            $c->commit(); }
        catch (Throwable $e) { $c->rollBack(); throw $e; }
    }
    abstract protected function jalankan(int $id): void;
}
class Peminjaman extends Transaksi {
    protected function jalankan(int $id): void {
        $ok = $this->db->query("UPDATE peminjaman SET status='dipinjam', tanggal_pinjam=CURDATE(), tanggal_jatuh_tempo=CURDATE()+INTERVAL 7 DAY WHERE id_peminjaman=? AND status='booking'", [$id])->rowCount();
        if (!$ok) throw new RuntimeException('Booking tidak ditemukan.');
        foreach ($this->detail($id) as $d) {
            $s = $this->db->query('UPDATE buku SET stok=stok-? WHERE id_buku=? AND stok>=?', [$d['jumlah'], $d['id_buku'], $d['jumlah']]);
            if (!$s->rowCount()) throw new RuntimeException('Stok buku tidak mencukupi.');
        }
    }
}
class Pengembalian extends Transaksi {
    public string $kondisi = 'Baik';
    protected function jalankan(int $id): void {
        $p = $this->db->query("SELECT GREATEST(DATEDIFF(CURDATE(), tanggal_jatuh_tempo),0) hari FROM peminjaman WHERE id_peminjaman=? AND status='dipinjam' FOR UPDATE", [$id])->fetch();
        if (!$p) throw new RuntimeException('Peminjaman tidak aktif.');
        $this->db->query('INSERT INTO pengembalian(id_peminjaman, tanggal_kembali, kondisi_buku) VALUES(?, CURDATE(), ?)', [$id, $this->kondisi]);
        if ($p['hari'] > 0) (new Denda($this->db))->simpanDenda((int)$this->db->getConnection()->lastInsertId(), $p['hari'], $this->hitungTotal($p['hari']));
        if ($this->kondisi !== 'Hilang') foreach ($this->detail($id) as $d) $this->db->query('UPDATE buku SET stok=stok+? WHERE id_buku=?', [$d['jumlah'], $d['id_buku']]);
        $this->db->query("UPDATE peminjaman SET status='kembali' WHERE id_peminjaman=?", [$id]);
    }
}
