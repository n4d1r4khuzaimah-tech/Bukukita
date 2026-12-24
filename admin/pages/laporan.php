<?php
$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$rows = $db->query("SELECT p.kode_booking, u.username, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.status, k.tanggal_kembali, k.kondisi_buku,
 COALESCE(n.jumlah_denda,0) denda, GROUP_CONCAT(b.judul SEPARATOR ', ') buku
 FROM peminjaman p JOIN users u USING(id_user) JOIN detail_peminjaman d USING(id_peminjaman) JOIN buku b USING(id_buku)
 LEFT JOIN pengembalian k USING(id_peminjaman) LEFT JOIN denda n USING(id_pengembalian)
 WHERE p.tanggal_pinjam BETWEEN ? AND ? GROUP BY p.id_peminjaman ORDER BY p.tanggal_pinjam", [$dari, $sampai])->fetchAll();
?>
<style>@media print { .main-header, .main-sidebar, .d-print-none { display:none !important } .content-wrapper { margin:0 !important } }</style>
<form class="form-inline mb-3 d-print-none">
    <input type="hidden" name="p" value="laporan">
    Dari <input type="date" class="form-control mx-2" name="dari" value="<?= e($dari) ?>">
    sampai <input type="date" class="form-control mx-2" name="sampai" value="<?= e($sampai) ?>">
    <button class="btn btn-primary mr-2">Tampilkan</button>
    <button type="button" class="btn btn-secondary" onclick="window.print()">Cetak</button>
</form>
<p>Periode <?= e($dari) ?> s.d. <?= e($sampai) ?>: <b><?= count($rows) ?></b> transaksi,
total denda <b>Rp<?= number_format(array_sum(array_column($rows, 'denda')), 0, ',', '.') ?></b></p>
<div class="card table-responsive"><table class="table table-bordered">
<tr><th>Kode</th><th>Anggota</th><th>Buku</th><th>Pinjam</th><th>Jatuh tempo</th><th>Kembali</th><th>Status</th><th>Kondisi</th><th>Denda</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['kode_booking']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['buku']) ?></td>
<td><?= $r['tanggal_pinjam'] ?></td><td><?= $r['tanggal_jatuh_tempo'] ?></td><td><?= $r['tanggal_kembali'] ?? '-' ?></td>
<td><?= $r['status'] ?></td><td><?= e($r['kondisi_buku'] ?? '-') ?></td><td>Rp<?= number_format($r['denda'], 0, ',', '.') ?></td></tr>
<?php endforeach ?>
</table></div>
