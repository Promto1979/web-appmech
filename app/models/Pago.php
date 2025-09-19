<?php
// app/models/Pago.php
require_once __DIR__ . '/../../conexion.php';

class Pago {

    /**
     * Guarda un nuevo pago en la base de datos.
     */
    public static function create($data) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO pagos (id_venta, metodo_pago, monto_pagado, fecha_pago, observaciones) 
                VALUES (:id_venta, :metodo_pago, :monto_pagado, :fecha_pago, :observaciones)";
        $stmt = $db->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Busca todos los pagos asociados a una venta.
     */
    public static function findByVentaId($id_venta) {
        $db = Conexion::Conectar();
        $sql = "SELECT * FROM pagos WHERE id_venta = :id_venta ORDER BY fecha_pago DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id_venta' => $id_venta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
