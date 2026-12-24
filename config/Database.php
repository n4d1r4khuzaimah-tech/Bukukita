<?php
class Database {
    private static ?Database $instance = null;
    private PDO $conn;
    private function __construct() {
        $this->conn = new PDO('mysql:host=localhost;dbname=db_perpustakaan;charset=utf8mb4', 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    }
    public static function getInstance(): self { return self::$instance ??= new self(); }
    public function getConnection(): PDO { return $this->conn; }
    public function query(string $sql, array $p = []): PDOStatement {
        $s = $this->conn->prepare($sql); $s->execute($p); return $s;
    }
}
