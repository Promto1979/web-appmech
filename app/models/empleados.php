<?php
require_once 'config/database.php';

class Empleado {
    private $db;

    public function __construct() {
        $this->db = conectar();
    }

    public function all() {
        $sql = "SELECT * FROM empleados";
        return $this->db->query($sql);
    }

    public function guardar($data) {
        $sql = "INSERT INTO empleados (nombre_empleado, apellido_empleado, documento_empleado, id_tipo_doc, telefono, correo, cargo)
                VALUES (:nombre, :apellido, :documento, :tipo_doc, :telefono, :correo, :cargo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function buscarPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM empleados WHERE id_empleado = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function actualizar($data) {
        $sql = "UPDATE empleados SET nombre_empleado=:nombre, apellido_empleado=:apellido,
                documento_empleado=:documento, id_tipo_doc=:tipo_doc, telefono=:telefono,
                correo=:correo, cargo=:cargo WHERE id_empleado=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM empleados WHERE id_empleado = ?");
        return $stmt->execute([$id]);
    }
}
