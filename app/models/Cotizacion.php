<?php
// app/models/Cotizacion.php

require_once __DIR__ . '/../../conexion.php';

class Cotizacion {

    /**
     * Obtiene todas las cotizaciones con datos del cliente.
     */
    public static function all() {
        $db = Conexion::Conectar();
        $sql = "SELECT coti.*, CONCAT(cli.nombre_cliente, ' ', cli.apellido_cliente) AS cliente_nombre
                FROM cotizaciones coti
                LEFT JOIN clientes cli ON coti.id_cliente = cli.id_cliente
                ORDER BY coti.fecha_creacion DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Busca todos los detalles de una cotización para editarla o convertirla en venta.
     */
    public static function findWithDetails($id_cotizacion) {
        $db = Conexion::Conectar();
        $resultado = [];

        // 1. Obtener datos principales de la cotización
        $sqlCotizacion = "SELECT * FROM cotizaciones WHERE id_cotizacion = :id";
        $stmtCotizacion = $db->prepare($sqlCotizacion);
        $stmtCotizacion->execute([':id' => $id_cotizacion]);
        $resultado['cotizacion'] = $stmtCotizacion->fetch(PDO::FETCH_ASSOC);

        // 2. Obtener los servicios asociados
        $sqlServicios = "SELECT cs.*, s.nombre_servicio
                         FROM cotizacion_servicios cs
                         JOIN servicios s ON cs.id_servicio = s.id_servicio
                         WHERE cs.id_cotizacion = :id";
        $stmtServicios = $db->prepare($sqlServicios);
        $stmtServicios->execute([':id' => $id_cotizacion]);
        $resultado['servicios'] = $stmtServicios->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    /**
     * Crea un nuevo registro de cotización y devuelve su ID.
     */
    public static function create($data) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO cotizaciones (id_cliente, id_vehiculo, id_empleado, estado, subtotal, impuestos, descuento, total) 
                VALUES (:id_cliente, :id_vehiculo, :id_empleado, :estado, :subtotal, :impuestos, :descuento, :total)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
        return $db->lastInsertId();
    }

    /**
     * Añade un servicio a una cotización en la tabla intermedia.
     */
    public static function addServicioToCotizacion($id_cotizacion, $id_servicio, $id_empleado, $precio) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO cotizacion_servicios (id_cotizacion, id_servicio, id_empleado, precio_unitario) 
                VALUES (:id_cotizacion, :id_servicio, :id_empleado, :precio)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':id_cotizacion' => $id_cotizacion,
            ':id_servicio' => $id_servicio,
            ':id_empleado' => $id_empleado,
            ':precio' => $precio
        ]);
    }
    
    /**
     * Obtiene los conteos de cotizaciones por estado.
     */
    public static function getConteosPorEstado() {
        $db = Conexion::Conectar();
        $sql = "SELECT estado, COUNT(*) as cantidad 
                FROM cotizaciones 
                WHERE estado IN ('Borrador', 'Enviada', 'Aprobada')
                GROUP BY estado";
        $stmt = $db->query($sql);
    
        $conteos = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $conteos[$row['estado']] = $row['cantidad'];
        }
        return $conteos;
    }   
    
    /**
 * Actualiza una cotización existente en la base de datos.
 */
    public static function update($data) {
        $db = Conexion::Conectar();
        $sql = "UPDATE cotizaciones SET
                    id_cliente = :id_cliente,
                    id_vehiculo = :id_vehiculo,
                    id_empleado = :id_empleado,
                    subtotal = :subtotal,
                    impuestos = :impuestos,
                    descuento = :descuento,
                    total = :total,
                    estado = :estado
                WHERE id_cotizacion = :id_cotizacion";
    
        $stmt = $db->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Elimina todos los servicios asociados a una cotización.
     */
    public static function limpiarServicios($id_cotizacion) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("DELETE FROM cotizacion_servicios WHERE id_cotizacion = :id");
        return $stmt->execute([':id' => $id_cotizacion]);
    }
    
    /**
     * Actualiza el estado de una cotización (ej. a 'Facturada').
     */
    public static function updateStatus($id_cotizacion, $nuevo_estado) {
        $db = Conexion::Conectar();
        $sql = "UPDATE cotizaciones SET estado = :estado WHERE id_cotizacion = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([':estado' => $nuevo_estado, ':id' => $id_cotizacion]);
    }
}