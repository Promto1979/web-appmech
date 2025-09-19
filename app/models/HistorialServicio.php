<?php
// app/models/HistorialServicio.php

require_once __DIR__ . '/../../conexion.php';

class HistorialServicio {

    public static function create($data) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO historial_servicios (id_vehiculo, id_servicio, id_venta, fecha_realizacion, descripcion, kilometraje) 
                VALUES (:id_vehiculo, :id_servicio, :id_venta, :fecha, :descripcion, :kilometraje)";
        $stmt = $db->prepare($sql);
        return $stmt->execute($data);
    }

    public static function findByVehiculoId($id_vehiculo) {
        $db = Conexion::Conectar();
        $sql = "SELECT h.fecha_servicio, h.descripcion, h.kilometraje, s.nombre_servicio, h.id_venta
                FROM historial_servicios h
                JOIN servicios s ON h.id_servicio = s.id_servicio
                WHERE h.id_vehiculo = :id_vehiculo
                ORDER BY h.fecha_servicio DESC"; // ✅ Se corrige también en el ORDER BY
        $stmt = $db->prepare($sql);
        $stmt->execute([':id_vehiculo' => $id_vehiculo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}