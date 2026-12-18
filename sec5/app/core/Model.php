<?php
abstract class Model {
    protected PDO $db;
    protected string $table;
    protected string $pk;

    public function __construct() { $this->db = Database::pdo(); }

    protected function q(string $sql, array $params = []): PDOStatement {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st;
    }
    protected function like(string $s): string { return '%' . addcslashes($s, '%_\\') . '%'; }

    public function find(int $id): ?array {
        $r = $this->q("SELECT * FROM `{$this->table}` WHERE `{$this->pk}` = ?", [$id])->fetch();
        return $r ?: null;
    }
    public function delete(int $id): bool {
        return $this->q("DELETE FROM `{$this->table}` WHERE `{$this->pk}` = ?", [$id])->rowCount() > 0;
    }
    public function count(): int {
        return (int)$this->q("SELECT COUNT(*) FROM `{$this->table}`")->fetchColumn();
    }
}
