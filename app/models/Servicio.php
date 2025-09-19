<?php
require_once __DIR__ . '/../../conexion.php';

class Servicio {

    public static function all() {
        $db = Conexion::Conectar();
        $sql = "SELECT s.id_servicio, s.nombre_servicio, s.descripcion, s.precio, ts.nombre_servicio AS tipo
                FROM servicios s
                JOIN tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio
                ORDER BY s.nombre_servicio ASC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("SELECT * FROM servicios WHERE id_servicio = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO servicios (nombre_servicio, descripcion, precio, id_tipo_servicio) 
                VALUES (:nombre, :descripcion, :precio, :id_tipo)";
        $stmt = $db->prepare($sql);
        return $stmt->execute($data);
    }

    public static function update($data) {
        $db = Conexion::Conectar();
        $sql = "UPDATE servicios SET nombre_servicio = :nombre, descripcion = :descripcion, 
                precio = :precio, id_tipo_servicio = :id_tipo
                WHERE id_servicio = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute($data);
    }

    public static function delete($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("DELETE FROM servicios WHERE id_servicio = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    public static function getTipos() {
        $db = Conexion::Conectar();
        return $db->query("SELECT * FROM tipo_servicio ORDER BY nombre_servicio ASC")->fetchAll(PDO::FETCH_ASSOC);
    }
}