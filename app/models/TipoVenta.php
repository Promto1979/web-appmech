<?php
// app/models/TipoVenta.php

require_once __DIR__ . '/../../conexion.php';

class TipoVenta {

    /**
     * Obtiene todos los tipos de venta de la base de datos.
     */
    public static function all() {
        $db = Conexion::Conectar();
    // ✅ CORRECCIÓN: Se usa el nombre de columna correcto 'nombre_venta'.
        $stmt = $db->query("SELECT id_tipo_venta, nombre_venta FROM tipo_venta ORDER BY nombre_venta ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}