<?php
abstract class User {
    public function __construct(protected Database $db) {}
    abstract public function tampilkanDashboard(): string;
}
class Anggota extends User {
    public function register(array $d): void {
        $c = $this->db->getConnection(); $c->beginTransaction();
        try {
            $this->db->query("INSERT INTO users(username,email,password,role) VALUES(?,?,?,'anggota')", [$d['nama'], $d['email'], password_hash($d['password'], PASSWORD_DEFAULT)]);
            $this->db->query('INSERT INTO anggota(id_user,alamat,no_hp,tanggal_daftar) VALUES(?,?,?,CURDATE())', [$c->lastInsertId(), $d['alamat'], $d['no_hp']]);
            $c->commit();
        } catch (PDOException $ex) { $c->rollBack(); throw $ex; }
    }
    public function tampilkanDashboard(): string { return 'index.php'; }
}
class Pustakawan extends User {
    public function login(string $email, string $password): array|false {
        $u = $this->db->query("SELECT * FROM users WHERE email=? AND role='pustakawan'", [$email])->fetch();
        return $u && password_verify($password, $u['password']) ? $u : false;
    }
    public function tampilkanDashboard(): string { return 'index.php'; }
}
