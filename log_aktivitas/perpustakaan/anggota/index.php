<?php require 'init.php'; $pesan = '';
if ($_POST) {
    if (!$uid) { header('Location: login.php'); exit; }
    $ids = array_unique(array_map('intval', (array)($_POST['id'] ?? [])));
    $c = $db->getConnection(); $c->beginTransaction();
    try {
        if (!$ids) throw new RuntimeException('Centang minimal satu buku.');
        $kode = 'BK'.strtoupper(bin2hex(random_bytes(4)));
        $db->query('INSERT INTO peminjaman(id_user,kode_booking) VALUES(?,?)', [$uid, $kode]);
        $idPinjam = $c->lastInsertId();
        foreach ($ids as $id) {
            $b = $db->query('SELECT judul, stok FROM buku WHERE id_buku=?', [$id])->fetch();
            if (!$b || $b['stok'] < 1) throw new RuntimeException('Stok habis: '.($b['judul'] ?? 'buku'));
            if ($db->query("SELECT 1 FROM peminjaman p JOIN detail_peminjaman d USING(id_peminjaman) WHERE p.id_user=? AND d.id_buku=? AND p.status<>'kembali'", [$uid, $id])->fetch())
                throw new RuntimeException('Masih kamu booking atau pinjam: '.$b['judul']);
            $db->query('INSERT INTO detail_peminjaman(id_peminjaman,id_buku,jumlah) VALUES(?,?,1)', [$idPinjam, $id]);
        }
        require_once __DIR__.'/../models/LogAktivitas.php';
        $nama = $db->query('SELECT username FROM users WHERE id_user=?', [$uid])->fetchColumn();
        (new LogAktivitas($db))->catat($nama, "Booking $kode");
        $c->commit(); $pesan = "Berhasil! Kode booking: $kode untuk ".count($ids)." buku. Tunjukkan ke pustakawan.";
    } catch (PDOException $ex) { $c->rollBack(); $pesan = 'Gagal mengajukan pinjaman.'; }
    catch (RuntimeException $ex) { $c->rollBack(); $pesan = $ex->getMessage(); }
}
$q = trim($_GET['q'] ?? '');
$buku = $db->query('SELECT b.*, k.nama_kategori FROM buku b JOIN kategori k USING(id_kategori) WHERE judul LIKE ? OR penulis LIKE ? ORDER BY judul', ["%$q%", "%$q%"])->fetchAll();
atas('Katalog Buku', true); ?>
<?php if ($pesan): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif ?>
<form class="input-group mb-4" action="index.php#katalog"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau penulis"><button class="btn btn-primary">Cari</button></form>
<div class="row g-3"><?php foreach ($buku as $b): ?>
<div class="col-sm-6 col-lg-4"><div class="card buku h-100 overflow-hidden"><div class="sampul" style="background:linear-gradient(135deg,hsl(<?= $b['id_buku']*67%360 ?>,55%,45%),hsl(<?= ($b['id_buku']*67+50)%360 ?>,60%,30%))"><i class="bi bi-book"></i></div><div class="card-body d-flex flex-column">
<h5><?= e($b['judul']) ?></h5><p class="mb-1"><?= e($b['penulis']) ?></p><p><span class="badge bg-secondary"><?= e($b['nama_kategori']) ?></span> Stok: <?= $b['stok'] ?></p>
<p class="small"><?= e($b['deskripsi']) ?></p>
<label class="btn btn-outline-primary w-100 mt-auto"><input type="checkbox" class="form-check-input me-2" form="pinjam" name="id[]" value="<?= $b['id_buku'] ?>" <?= $b['stok']<1?'disabled':'' ?>>Pilih buku</label>
</div></div></div>
<?php endforeach; if (!$buku) echo '<p>Buku tidak ditemukan.</p>'; ?></div>
<form id="pinjam" method="post" action="index.php#katalog" class="sticky-bottom bg-white py-3"><?= csrf() ?><button class="btn btn-primary w-100">Ajukan Pinjam Buku Terpilih</button></form>
<?php bawah();
