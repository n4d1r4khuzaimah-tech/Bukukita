<?php if ($_POST) {
    $t = $_POST['aksi'] === 'verifikasi' ? new Peminjaman($db) : new Pengembalian($db);
    if ($t instanceof Pengembalian) $t->kondisi = in_array($_POST['kondisi'] ?? '', ['Baik','Rusak','Hilang']) ? $_POST['kondisi'] : 'Baik';
    $t->prosesTransaksi((int)$_POST['id']); header('Location: ?p=transaksi'); exit;
}
$rows = $db->query("SELECT p.*, u.username, GROUP_CONCAT(b.judul,' (',d.jumlah,')' SEPARATOR ', ') buku, GREATEST(DATEDIFF(CURDATE(),p.tanggal_jatuh_tempo),0) telat
 FROM peminjaman p JOIN users u USING(id_user) JOIN detail_peminjaman d USING(id_peminjaman) JOIN buku b USING(id_buku)
 GROUP BY p.id_peminjaman ORDER BY p.status, p.id_peminjaman DESC")->fetchAll(); ?>
<div class="card table-responsive"><table class="table"><tr><th>Kode</th><th>Anggota</th><th>Buku</th><th>Jatuh tempo</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): $denda = $r['telat'] * Transaksi::TARIF; ?><tr><td><?= e($r['kode_booking']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['buku']) ?></td><td><?= $r['tanggal_jatuh_tempo'] ?? '-' ?></td><td><?= $r['status'] ?></td><td>
<?php if ($r['status']=='booking'): echo tombol('verifikasi',$r['id_peminjaman'],'Verifikasi','success');
elseif ($r['status']=='dipinjam'): ?>
<form method="post" class="form-inline" onsubmit="return confirm('Lanjutkan?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id_peminjaman'] ?>">
<select name="kondisi" class="form-control form-control-sm mr-1"><option>Baik</option><option>Rusak</option><option>Hilang</option></select>
<button name="aksi" value="kembali" class="btn btn-sm btn-<?= $denda?'danger':'primary' ?>"><?= $denda ? 'Denda lunas Rp'.number_format($denda,0,',','.').' & kembalikan' : 'Kembalikan' ?></button></form>
<?php endif ?>
</td></tr><?php endforeach ?></table></div>
