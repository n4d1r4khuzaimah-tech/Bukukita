<?php $m = new Buku($db);
if ($_POST) {
    ($_POST['aksi'] === 'hapus') ? $m->hapus((int)$_POST['id']) : $m->simpan($_POST, (int)$_POST['id']);
    header('Location: ?p=buku'); exit;
}
$b = $m->find((int)($_GET['edit'] ?? 0)) ?: []; ?>
<form method="post" class="card card-body"><?= csrf() ?><input type="hidden" name="id" value="<?= $b['id_buku'] ?? 0 ?>"><div class="row">
<?php foreach (['judul','isbn','penulis','penerbit','tahun_terbit','stok'] as $f): ?>
<div class="col-md-4 mb-2"><input class="form-control" name="<?= $f ?>" placeholder="<?= ucwords(str_replace('_',' ',$f)) ?>" value="<?= e($b[$f] ?? '') ?>" <?= in_array($f,['judul','isbn','penulis','stok'])?'required':'' ?>></div>
<?php endforeach;
foreach (['id_kategori'=>['kategori','nama_kategori'], 'id_rak'=>['rak_buku','nama_rak']] as $f=>[$t,$n]): ?>
<div class="col-md-4 mb-2"><select class="form-control" name="<?= $f ?>"><?php foreach ($db->query("SELECT * FROM $t") as $o): ?>
<option value="<?= $o[$f] ?>" <?= ($b[$f] ?? 0)==$o[$f]?'selected':'' ?>><?= e($o[$n]) ?></option><?php endforeach ?></select></div>
<?php endforeach ?>
</div><button class="btn btn-primary" name="aksi" value="simpan"><?= $b ? 'Simpan perubahan' : 'Tambah buku' ?></button></form>
<div class="card table-responsive"><table class="table"><tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Rak</th><th>Stok</th><th>Aksi</th></tr>
<?php foreach ($m->getAll() as $r): ?><tr><td><?= e($r['judul']) ?></td><td><?= e($r['penulis']) ?></td><td><?= e($r['nama_kategori']) ?></td><td><?= e($r['nama_rak']) ?></td><td><?= $r['stok'] ?></td>
<td><a class="btn btn-sm btn-warning" href="?p=buku&edit=<?= $r['id_buku'] ?>">Edit</a> <?= tombol('hapus',$r['id_buku'],'Hapus','danger') ?></td></tr><?php endforeach ?></table></div>
