<?php
require_once __DIR__ . '/../../conexion.php';

class Vehiculo {

    public static function all() {
        $db = Conexion::Conectar();
        // Usamos JOIN para obtener el nombre del propietario del vehículo.
        $sql = "SELECT v.*, c.nombre_cliente, c.apellido_cliente 
                FROM vehiculos v
                JOIN clientes c ON v.id_cliente = c.id_cliente
                ORDER BY v.id_vehiculo DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("SELECT * FROM vehiculos WHERE id_vehiculo = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO vehiculos (id_cliente, placa, marca, modelo, anio, tipo_vehiculo) 
                VALUES (:id_cliente, :placa, :marca, :modelo, :anio, :tipo_vehiculo)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':id_cliente' => $data['id_cliente'],
            ':placa' => $data['placa'],
            ':marca' => $data['marca'],
            ':modelo' => $data['modelo'],
            ':anio' => $data['anio'],
            ':tipo_vehiculo' => $data['tipo_vehiculo']
        ]);
    }
    
    // Aquí irían los métodos update() y delete()
}