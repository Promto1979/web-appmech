<?php
require_once __DIR__ . '/../../conexion.php';

class Empleado {

    public static function all() {
        $db = Conexion::Conectar();
        $stmt = $db->query("SELECT * FROM empleados ORDER BY id_empleado DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("SELECT * FROM empleados WHERE id_empleado = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO empleados (nombre_empleado, apellido_empleado, documento_empleado, correo, telefono, cargo) 
                VALUES (:nombre, :apellido, :documento, :correo, :telefono, :cargo)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $data['nombre_empleado'],
            ':apellido' => $data['apellido_empleado'],
            ':documento' => $data['documento_empleado'],
            ':correo' => $data['correo'],
            ':telefono' => $data['telefono'],
            ':cargo' => $data['cargo']
        ]);
    }

    public static function update($data) {
        $db = Conexion::Conectar();
        $sql = "UPDATE empleados SET nombre_empleado = :nombre, apellido_empleado = :apellido, 
                documento_empleado = :documento, correo = :correo, telefono = :telefono, cargo = :cargo
                WHERE id_empleado = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':id' => $data['id_empleado'],
            ':nombre' => $data['nombre_empleado'],
            ':apellido' => $data['apellido_empleado'],
            ':documento' => $data['documento_empleado'],
            ':correo' => $data['correo'],
            ':telefono' => $data['telefono'],
            ':cargo' => $data['cargo']
        ]);
    }

    public static function delete($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("DELETE FROM empleados WHERE id_empleado = :id");
        return $stmt->execute([':id' => $id]);
    }
}