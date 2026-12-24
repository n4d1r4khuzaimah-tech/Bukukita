<?php require 'init.php'; require __DIR__.'/../models/User.php'; $pesan = '';
if ($_POST) {
    $d = array_map('trim', $_POST);
    if (!$d['nama'] || !$d['alamat'] || !$d['no_hp'] || !filter_var($d['email'], FILTER_VALIDATE_EMAIL) || strlen($_POST['password']) < 6) $pesan = 'Lengkapi semua data, password minimal 6 karakter.';
    elseif ($db->query('SELECT 1 FROM users WHERE email=?', [$d['email']])->fetch()) $pesan = 'Email sudah terdaftar.';
    else { (new Anggota($db))->register(['password'=>$_POST['password']] + $d); header('Location: login.php'); exit; }
}
atas('Daftar Anggota'); ?>
<form method="post" class="col-md-5 mx-auto card shadow p-4"><?= csrf() ?><p class="text-danger"><?= $pesan ?></p>
<input class="form-control mb-2" name="nama" placeholder="Nama" required>
<input class="form-control mb-2" name="alamat" placeholder="Alamat" required>
<input class="form-control mb-2" name="no_hp" placeholder="Nomor HP" required>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" minlength="6" required>
<button class="btn btn-primary">Daftar</button>
<p class="mt-3 mb-0 text-center">Sudah punya akun? <a href="login.php">Login</a></p></form>
<?php bawah();
