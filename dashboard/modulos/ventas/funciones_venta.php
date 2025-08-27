<?php
require_once __DIR__ . '/../../../config/config.php';

// Función para registrar una venta
function registrar_venta($tipo_venta, $cod_cliente, $cod_empleado, $cod_elemento, $cantidad_elem, $valor_elem) {
    global $pdo;
    $
