<?php require 'init.php'; require __DIR__.'/../models/User.php'; $pesan = '';
if ($_POST) {
    $admin = (new Pustakawan($db))->login($_POST['email'], $_POST['password']);
    if ($admin) {
        session_write_close();
        session_name('PHPSESSID');
        session_id($_COOKIE['PHPSESSID'] ?? session_create_id());
        session_start(); session_regenerate_id(true);
        $_SESSION['admin'] = $admin['username'];
        header('Location: ../admin/index.php'); exit;
    }
    $u = $db->query("SELECT * FROM users WHERE email=? AND role='anggota'", [$_POST['email']])->fetch();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true); $_SESSION['anggota'] = ['id'=>$u['id_user']];
        header('Location: index.php'); exit;
    }
    $pesan = 'Email atau password salah.';
}
atas('Login'); ?>
<?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'timeout'): ?>
    <div class="alert alert-warning text-center" role="alert">
        Sesi Anda telah berakhir karena tidak ada aktivitas selama 5 menit. Silakan login kembali.
    </div>
<?php endif; ?>
<form method="post" class="col-md-5 mx-auto card shadow p-4"><?= csrf() ?><p class="text-danger"><?= $pesan ?></p>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<button class="btn btn-primary">Masuk</button></form>
<?php bawah();