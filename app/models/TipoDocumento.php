<?php
// app/models/TipoDocumento.php

require_once __DIR__ . '/../../conexion.php';

class TipoDocumento {
    /**
     * Obtiene todos los tipos de documento de la base de datos.
     */
    public static function all() {
        $db = Conexion::Conectar();
        // Usamos 'nombre_doc' que es el nombre correcto de tu columna
        $stmt = $db->query("SELECT id_tipo_doc, nombre_doc FROM tipo_documento ORDER BY nombre_doc ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}