<?php

class Role {
    private $db;
    public function __construct(PDO $pdo) { $this->db = $pdo; }
    public function all() {
        $stmt = $this->db->query("SELECT * FROM roles ORDER BY nombre");
        return $stmt->fetchAll();
    }
}
