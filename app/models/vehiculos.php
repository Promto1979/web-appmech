<?php
// app/models/Vehiculo.php
require_once __DIR__ . '/../../config/conexion.php';

class Vehiculo {
    private $db;

    public function __construct() {
        $this->db = Conexion::Conectar();
    }

    public function obtenerTodos() {
        $sql = "SELECT v.id_vehiculo, v.placa, v.marca, v.modelo, v.anio, v.tipo_vehiculo,
                       c.nombre_cliente AS propietario
                FROM vehiculos v
                INNER JOIN clientes c ON v.id_cliente = c.id_cliente
                ORDER BY v.id_vehiculo DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM vehiculos WHERE id_vehiculo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($data) {
        $sql = "INSERT INTO vehiculos (placa, marca, modelo, anio, tipo_vehiculo, id_cliente)
                VALUES (:placa, :marca, :modelo, :anio, :tipo_vehiculo, :id_cliente)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function actualizar($data) {
        $sql = "UPDATE vehiculos 
                SET placa = :placa, marca = :marca, modelo = :modelo, anio = :anio, 
                    tipo_vehiculo = :tipo_vehiculo, id_cliente = :id_cliente
                WHERE id_vehiculo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM vehiculos WHERE id_vehiculo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}