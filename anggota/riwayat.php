<?php require 'init.php';
if (!$uid) { header('Location: login.php'); exit; }
$rows = $db->query("SELECT p.*, GROUP_CONCAT(b.judul SEPARATOR ', ') judul, k.tanggal_kembali, n.jumlah_denda,
 GREATEST(DATEDIFF(CURDATE(),p.tanggal_jatuh_tempo),0) telat
 FROM peminjaman p JOIN detail_peminjaman d USING(id_peminjaman) JOIN buku b USING(id_buku)
 LEFT JOIN pengembalian k USING(id_peminjaman) LEFT JOIN denda n USING(id_pengembalian)
 WHERE p.id_user=? GROUP BY p.id_peminjaman ORDER BY p.id_peminjaman DESC", [$uid])->fetchAll();
atas('Riwayat Pinjam & Denda'); ?>
<div class="table-responsive"><table class="table"><tr><th>Kode</th><th>Buku</th><th>Status</th><th>Jatuh tempo</th><th>Kembali</th><th>Denda</th></tr>
<?php foreach ($rows as $r): $denda = $r['status']=='dipinjam' ? $r['telat']*2000 : (int)$r['jumlah_denda']; ?>
<tr><td><?= e($r['kode_booking']) ?></td><td><?= e($r['judul']) ?></td><td><?= $r['status'] ?></td><td><?= $r['tanggal_jatuh_tempo'] ?? '-' ?></td><td><?= $r['tanggal_kembali'] ?? '-' ?></td><td>Rp<?= number_format($denda,0,',','.') ?></td></tr>
<?php endforeach ?></table></div>
<?php bawah();
