<?php
// app/models/EstadoServicio.php

require_once __DIR__ . '/../../conexion.php';

class EstadoServicio {

    public static function all() {
        $db = Conexion::Conectar();
        // ✅ Se corrige el nombre de la tabla a 'estado_servicio'
        $stmt = $db->query("SELECT * FROM estado_servicio ORDER BY id_estado ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}