<?php
class LogAktivitas {
    public function __construct(private Database $db) {}
    public function catat(string $pelaku, string $aktivitas): void {
        $this->db->query('INSERT INTO log_aktivitas(pelaku,aktivitas,waktu) VALUES(?,?,?)', [$pelaku, $aktivitas, (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d H:i:s')]);
    }
    public function getSemua(): array { return $this->db->query('SELECT * FROM log_aktivitas ORDER BY id_log DESC LIMIT 100')->fetchAll(); }
}
