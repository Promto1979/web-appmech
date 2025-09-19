<?php
require_once __DIR__ . '/../../conexion.php';

class Proveedor {

    public static function all() {
        $db = Conexion::Conectar();
        $stmt = $db->query("SELECT * FROM proveedores ORDER BY nombre_proveedor ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("SELECT * FROM proveedores WHERE id_proveedor = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO proveedores (nombre_proveedor, contacto, telefono, correo, direccion) 
                VALUES (:nombre, :contacto, :telefono, :correo, :direccion)";
        $stmt = $db->prepare($sql);
        return $stmt->execute($data);
    }

    public static function update($data) {
        $db = Conexion::Conectar();
        $sql = "UPDATE proveedores SET nombre_proveedor = :nombre, contacto = :contacto, 
                telefono = :telefono, correo = :correo, direccion = :direccion
                WHERE id_proveedor = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute($data);
    }

    public static function delete($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("DELETE FROM proveedores WHERE id_proveedor = :id");
        return $stmt->execute([':id' => $id]);
    }
}