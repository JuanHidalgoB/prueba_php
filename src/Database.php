<?php

class Database {
    private $pdo;
    public function __construct(array $cfg = []) {
        $host = $cfg['host'] ?? '127.0.0.1';
        $port = $cfg['port'] ?? 3306;
        $db   = $cfg['db']   ?? 'prueba_php';
        $user = $cfg['user'] ?? 'root';
        $pass = $cfg['pass'] ?? 'root'; // cambiar segun entorno

        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
        try {
            $this->pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("DB connection failed: " . $e->getMessage());
        }
    }

    public function pdo() {
        return $this->pdo;
    }
}
