<?php

require_once __DIR__ . "/conexion.php";

class Producto extends DB {

    public function validar($datos) {
        $errors = [];

        if (empty(trim($datos["codigo"] ?? ""))) {
            $errors[] = "El código es obligatorio.";
        }

        if (empty(trim($datos["producto"] ?? ""))) {
            $errors[] = "El nombre del producto es obligatorio.";
        }

        if (!isset($datos["precio"]) || $datos["precio"] === "" || !is_numeric($datos["precio"]) || $datos["precio"] <= 0) {
            $errors[] = "El precio debe ser mayor que 0.";
        }

        if (!isset($datos["cantidad"]) || $datos["cantidad"] === "" || !is_numeric($datos["cantidad"]) || $datos["cantidad"] < 0) {
            $errors[] = "La cantidad no puede ser negativa.";
        }

        return $errors;
    }

    public function guardar($datos) {
        $sql = "INSERT INTO productos (codigo, producto, precio, cantidad)
                VALUES (:codigo, :producto, :precio, :cantidad)";

        $this->query($sql, [
            ":codigo" => $datos["codigo"],
            ":producto" => $datos["producto"],
            ":precio" => $datos["precio"],
            ":cantidad" => $datos["cantidad"]
        ]);
    }

    public function editar($datos) {
        $sql = "UPDATE productos 
                SET codigo = :codigo, producto = :producto, precio = :precio, cantidad = :cantidad
                WHERE id = :id";

        $this->query($sql, [
            ":id" => $datos["id"],
            ":codigo" => $datos["codigo"],
            ":producto" => $datos["producto"],
            ":precio" => $datos["precio"],
            ":cantidad" => $datos["cantidad"]
        ]);
    }

    public function buscar($id) {
        $sql = "SELECT * FROM productos WHERE id = :id";
        return $this->query($sql, [":id" => $id])->fetch(PDO::FETCH_ASSOC);
    }

    public function listar() {
        $sql = "SELECT * FROM productos ORDER BY id DESC";
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}