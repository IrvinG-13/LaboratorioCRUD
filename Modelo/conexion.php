<?php

class DB {
    private $host = "localhost";
    private $db = "productosdb";
    private $user = "root";
    private $pass = "";
    private $charset = "utf8mb4";
    protected $pdo;

    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
            $this->pdo = new PDO($dsn, $this->user, $this->pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die(json_encode([
                "success" => false,
                "message" => "Error de conexión con la base de datos.",
                "errors" => [$e->getMessage()]
            ]));
        }
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}