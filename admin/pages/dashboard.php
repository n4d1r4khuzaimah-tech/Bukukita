<div class="row"><?php foreach ([
 'Judul Buku'=>'SELECT COUNT(*) FROM buku', 'Booking'=>"SELECT COUNT(*) FROM peminjaman WHERE status='booking'",
 'Dipinjam'=>"SELECT COUNT(*) FROM peminjaman WHERE status='dipinjam'", 'Total Denda (Rp)'=>'SELECT COALESCE(SUM(jumlah_denda),0) FROM denda'] as $l=>$q): ?>
<div class="col-md-3"><div class="small-box bg-info"><div class="inner"><h3><?= number_format($db->query($q)->fetchColumn(),0,',','.') ?></h3><p><?= $l ?></p></div></div></div>
<?php endforeach ?></div>
