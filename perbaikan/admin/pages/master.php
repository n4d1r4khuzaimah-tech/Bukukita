<?php $jenis = ['kategori'=>['kategori','id_kategori','nama_kategori'], 'rak'=>['rak_buku','id_rak','nama_rak']];
require_once __DIR__.'/../../models/Kategori.php';
require_once __DIR__.'/../../models/RakBuku.php';
$kategori = new Kategori($db); $rak = new RakBuku($db);
if ($_POST) {
    $j = $_POST['jenis'] ?? $_GET['j'];
    if (isset($_POST['nama'])) $j === 'kategori' ? $kategori->tambahKategori($_POST['nama'], $_POST['deskripsi']) : $rak->tambahRak($_POST['nama'], $_POST['lokasi_rak'], $_POST['keterangan']);
    else $j === 'kategori' ? $kategori->hapusKategori((int)$_POST['id']) : $rak->hapusRak((int)$_POST['id']);
    header('Location: ?p=master'); exit;
} ?>
<div class="row"><?php foreach ($jenis as $j=>[$t,$id,$n]): ?><div class="col-md-6"><div class="card card-body">
<h5><?= ucfirst($j) ?></h5><form method="post" class="input-group mb-2"><?= csrf() ?><input type="hidden" name="jenis" value="<?= $j ?>"><input class="form-control" name="nama" placeholder="Nama" required><?php foreach ($j=='kategori' ? ['deskripsi'] : ['lokasi_rak','keterangan'] as $k): ?><input class="form-control" name="<?= $k ?>" placeholder="<?= ucwords(str_replace('_',' ',$k)) ?>"><?php endforeach ?><button class="btn btn-primary">Tambah</button></form>
<table class="table table-sm"><?php foreach ($j=='kategori' ? $kategori->getAllKategori() : $rak->getAllRak() as $r): ?><tr><td><?= e($r[$n]) ?><br><small><?= e($j=='kategori' ? $r['deskripsi'] : trim($r['lokasi_rak'].' '.$r['keterangan'])) ?></small></td><td><form method="post" action="?p=master&j=<?= $j ?>"><?= csrf() ?><button class="btn btn-sm btn-danger" name="id" value="<?= $r[$id] ?>">Hapus</button></form></td></tr><?php endforeach ?></table>
</div></div><?php endforeach ?></div>
