<?php
session_start();
require __DIR__.'/../config/Database.php';
require __DIR__.'/../models/Buku.php';
require __DIR__.'/../models/Transaksi.php';
$db = Database::getInstance();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) exit('Token tidak valid');
function e($s): string { return htmlspecialchars((string)$s); }
function csrf(): string { return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">'; }
function tombol(string $aksi, int $id, string $label, string $warna): string {
    return '<form method="post" class="d-inline" onsubmit="return confirm(\'Lanjutkan?\')">'.csrf()."<input type=hidden name=id value=$id><button name=aksi value=$aksi class='btn btn-sm btn-$warna'>$label</button></form>";
}
