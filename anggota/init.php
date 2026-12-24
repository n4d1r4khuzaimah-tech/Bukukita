<?php
$timeout_duration = 300; 
if (isset($_SESSION['last_activity'])) {
    $elapsed_time = time() - $_SESSION['last_activity'];
    if ($elapsed_time >= $timeout_duration) {
        // Hapus semua data session dan logout otomatis
        session_unset();
        session_destroy();
        header("Location: login.php?pesan=timeout");
        exit();
    }
}
$_SESSION['last_activity'] = time();
session_name('ANGGOTA'); session_start();
require __DIR__.'/../config/Database.php';
$db = Database::getInstance();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) exit('Token tidak valid');
$uid = $_SESSION['anggota']['id'] ?? 0;
function e($s): string { return htmlspecialchars((string)$s); }
function csrf(): string { return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">'; }
function atas(string $judul, bool $hero = false): void { global $uid; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $judul ?> - BukuKita</title>
<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/main.css" rel="stylesheet"><link rel="icon" type="image/svg+xml" href="assets/img/buku.svg">
<style>html{scroll-behavior:smooth}.header{--background-color:rgba(0,0,0,.85)}section{scroll-margin-top:60px}
.sampul{height:140px;display:flex;align-items:center;justify-content:center;font-size:3.5rem;color:#fff}
.buku{transition:.3s}.buku:hover{transform:translateY(-8px);box-shadow:0 10px 25px rgba(0,0,0,.15)}</style></head><body>
<header id="header" class="header d-flex align-items-center fixed-top">
<div class="container d-flex align-items-center justify-content-between">
<a href="index.php" class="logo d-flex align-items-center"><img src="assets/img/buku.svg" alt="Logo BUKIT" style="height:32px; width:auto; margin-right:10px;">
<h1 class="sitename">BUKIT (Buku Kita)</h1></a>
<nav id="navmenu" class="navmenu"><ul><li><a href="index.php">Katalog</a></li>
<?php if ($uid): ?><li><a href="riwayat.php">Riwayat</a></li><li><a href="logout.php">Logout</a></li>
<?php else: ?><li><a href="login.php">Login</a></li><li><a href="daftar.php">Daftar</a></li><?php endif ?></ul>
<i class="mobile-nav-toggle d-xl-none bi bi-list" onclick="document.body.classList.toggle('mobile-nav-active')"></i></nav>
</div></header>
<main class="main">
<?php if ($hero): ?>
<section class="hero section dark-background"><img src="assets/img/perpustakaan-hero.jpg" class="hero-bg" alt="Perpustakaan">
<div class="container text-center position-relative"><h2>Selamat Datang di BUKIT (Buku Kita)</h2><p>Cari buku, ajukan pinjam, ambil di meja layanan.</p>
<div><a href="#katalog" class="cta-btn">Lihat Katalog</a><a href="<?= $uid ? 'riwayat.php' : 'daftar.php' ?>" class="cta-btn2"><?= $uid ? 'Riwayat Saya' : 'Daftar Anggota' ?></a></div></div></section>
<section class="section light-background"><div class="container"><div class="row g-4 text-center">
<?php foreach (['search'=>['1. Cari Buku','Temukan judul atau penulis di katalog.'], 'bookmark-check'=>['2. Ajukan Pinjam','Dapatkan kode booking.'], 'person-check'=>['3. Verifikasi','Tunjukkan kode ke pustakawan.'], 'calendar-week'=>['4. Kembalikan','Maksimal 7 hari. Denda Rp2.000 per hari.']] as $ikon=>[$t,$isi]): ?>
<div class="col-md-3"><div class="card buku h-100 p-4"><i class="bi bi-<?= $ikon ?> fs-1 text-info"></i><h5 class="mt-2"><?= $t ?></h5><p class="mb-0"><?= $isi ?></p></div></div>
<?php endforeach ?></div></div></section>
<?php endif ?>
<section id="katalog" class="section" style="<?= $hero ? '' : 'padding-top:120px;min-height:80vh' ?>"><div class="container"><h2 class="mb-4 text-center"><?= $judul ?></h2>
<?php }
function bawah(): void { ?>
</div></section></main>
<footer class="dark-background text-center py-5" style="background:#262626;color:#fff"><h4>Buku Kita</h4><p class="mb-1">Sistem Informasi Peminjaman Buku</p>
<small>Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a></small></footer>
</body></html>
<?php }
