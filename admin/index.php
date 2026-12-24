<?php require 'init.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
$menu = ['dashboard'=>'Dashboard','buku'=>'Data Buku','master'=>'Kategori & Rak','transaksi'=>'Peminjaman','laporan'=>'Laporan Sirkulasi','log'=>'Log Aktivitas'];
$p = isset($menu[$_GET['p'] ?? '']) ? $_GET['p'] : 'dashboard';
$pesan = '';
ob_start();
try { require "pages/$p.php"; }
catch (PDOException $ex) { $pesan = 'Gagal: data duplikat, masih dipakai, atau tabel belum sesuai.'; error_log($ex->getMessage()); }
catch (RuntimeException $ex) { $pesan = $ex->getMessage(); }
$isi = ob_get_clean(); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $menu[$p] ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css"><link rel="icon" type="image/svg+xml" href="../anggota/assets/img/buku.svg"></head>
<body class="sidebar-mini"><div class="wrapper">
<nav class="main-header navbar navbar-white navbar-light"><a class="nav-link" data-widget="pushmenu" href="#">☰</a><a class="ml-auto" href="logout.php">Logout</a></nav>
<aside class="main-sidebar sidebar-dark-primary"><a class="brand-link"><span class="brand-text">BUKIT (Buku Kita)</span></a>
<div class="sidebar"><ul class="nav nav-pills nav-sidebar flex-column">
<?php foreach ($menu as $k=>$v): ?><li class="nav-item"><a class="nav-link <?= $k==$p?'active':'' ?>" href="?p=<?= $k ?>"><p><?= $v ?></p></a></li><?php endforeach ?>
</ul></div></aside>
<div class="content-wrapper p-3"><h3><?= $menu[$p] ?></h3>
<?php if ($pesan): ?><div class="alert alert-warning"><?= e($pesan) ?> <a href="?p=<?= $p ?>">Muat ulang</a></div><?php endif ?>
<?= $isi ?></div></div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script></body></html>
