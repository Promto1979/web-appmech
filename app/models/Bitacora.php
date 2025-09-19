<?php
// app/models/Bitacora.php
require_once __DIR__ . '/../../conexion.php';

class Bitacora {

    /**
     * Registra una nueva acción en la bitácora.
     */
    public static function log(int $id_usuario, string $accion) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO bitacora_usuarios (id_usuario, accion, fecha, ip_usuario) 
                VALUES (:id_usuario, :accion, :fecha, :ip)";
        
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':id_usuario' => $id_usuario,
            ':accion' => $accion,
            ':fecha' => date('Y-m-d H:i:s'),
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? 'Desconocida'
        ]);
    }

    /**
     * Obtiene todos los registros de la bitácora.
     */
    public static function all() {
        $db = Conexion::Conectar();
        // Unimos con usuarios y empleados para mostrar el nombre, no solo el ID.
        $sql = "SELECT b.fecha, b.accion, b.ip_usuario, 
                       CONCAT(e.nombre_empleado, ' ', e.apellido_empleado) AS nombre_usuario
                FROM bitacora_usuarios b
                JOIN usuarios u ON b.id_usuario = u.id_usuario
                LEFT JOIN empleados e ON u.id_empleado = e.id_empleado
                ORDER BY b.fecha DESC
                LIMIT 100"; // Limitamos a los últimos 100 registros por rendimiento
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}