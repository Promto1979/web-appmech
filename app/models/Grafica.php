<?php
require_once __DIR__ . '/../../conexion.php';

class Grafica {

    /**
     * Obtiene los 5 servicios más vendidos.
     * Asume que tienes una tabla que relaciona ventas y servicios.
     */
    public static function getServiciosMasPopulares() {
        $db = Conexion::Conectar();
        // Nota: Esta consulta asume una tabla 'venta_servicios' que relaciona ventas con servicios.
        // Si tu estructura es diferente, necesitarás ajustarla.
        $sql = "SELECT s.nombre_servicio, COUNT(vs.id_servicio) AS cantidad
                FROM venta_servicios vs
                JOIN servicios s ON vs.id_servicio = s.id_servicio
                GROUP BY s.nombre_servicio
                ORDER BY cantidad DESC
                LIMIT 5";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cuenta cuántas ventas ha realizado cada empleado.
     */
    public static function getServiciosPorEmpleado() {
        $db = Conexion::Conectar();
    // Esta consulta une las tablas para contar los servicios por empleado
        $sql = "SELECT e.nombre_empleado, COUNT(vs.id_servicio) AS cantidad
            FROM venta_servicios vs
            JOIN ventas v ON vs.id_venta = v.id_venta
            JOIN empleados e ON v.id_empleado = e.id_empleado
            GROUP BY e.nombre_empleado
            ORDER BY cantidad DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Cuenta cuántos vehículos tiene cada cliente (Top 5).
     */
    public static function getVehiculosPorCliente() {
        $db = Conexion::Conectar();
        $sql = "SELECT CONCAT(c.nombre_cliente, ' ', c.apellido_cliente) AS nombre_completo, COUNT(v.id_vehiculo) AS cantidad
                FROM vehiculos v
                JOIN clientes c ON v.id_cliente = c.id_cliente
                GROUP BY nombre_completo
                ORDER BY cantidad DESC
                LIMIT 5";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}