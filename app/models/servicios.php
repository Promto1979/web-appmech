<?php
require_once __DIR__ . '/../../config/conexion.php';

class Servicio {
    private $conn;

    public function __construct() {
        $this->conn = Conexion::Conectar();
    }

    public function obtenerTodos() {
        $stmt = $this->conn->query("SELECT * FROM servicios");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM servicios WHERE id_servicio = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($nombre, $descripcion, $precio) {
        $stmt = $this->conn->prepare("INSERT INTO servicios (nombre_servicio, descripcion, precio) VALUES (?, ?, ?)");
        return $stmt->execute([$nombre, $descripcion, $precio]);
    }

    public function actualizar($id, $nombre, $descripcion, $precio) {
        $stmt = $this->conn->prepare("UPDATE servicios SET nombre_servicio=?, descripcion=?, precio=? WHERE id_servicio=?");
        return $stmt->execute([$nombre, $descripcion, $precio, $id]);
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM servicios WHERE id_servicio=?");
        return $stmt->execute([$id]);
    }
}