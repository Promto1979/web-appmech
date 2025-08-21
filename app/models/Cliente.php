<?php
require_once 'config/database.php';

class Cliente {
    public static function all() {
        $db = Database::connect();
        $sql = "SELECT * FROM clientes";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function guardar($data) {
        $db = Database::connect();
        $sql = "INSERT INTO clientes (nombre, apellido, telefono, direccion)
                VALUES (:nombre, :apellido, :telefono, :direccion)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
    }

    public static function buscarPorId($id) {
        $db = Database::connect();
        $sql = "SELECT * FROM clientes WHERE id_cliente = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function actualizar($data) {
        $db = Database::connect();
        $sql = "UPDATE clientes SET nombre=:nombre, apellido=:apellido, telefono=:telefono, direccion=:direccion WHERE id_cliente=:id_cliente";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
    }

    public static function eliminar($id) {
        $db = Database::connect();
        $sql = "DELETE FROM clientes WHERE id_cliente = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
    }
}
