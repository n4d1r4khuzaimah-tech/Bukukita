<?php require 'init.php';
$err = '';
if ($_POST) {
    require __DIR__.'/../models/User.php';
    $u = (new Pustakawan($db))->login($_POST['email'], $_POST['password']);
    if ($u) {
        session_regenerate_id(true); $_SESSION['admin'] = $u['username']; header('Location: index.php'); exit;
    }
    $err = 'Email atau password salah';
} ?>
<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
<link rel="icon" type="image/svg+xml" href="../anggota/assets/img/buku.svg">
<body class="login-page"><div class="login-box card card-body">
<h4 class="text-center">Admin Perpustakaan</h4><p class="text-danger"><?= $err ?></p>
<form method="post"><?= csrf() ?>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<button class="btn btn-primary btn-block">Masuk</button></form></div></body>
