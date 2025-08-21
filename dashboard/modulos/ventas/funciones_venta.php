<?php
// Incluir la conexión a la base de datos
include('../includes/db.php');

// Función para registrar una venta
function registrar_venta($tipo_venta, $cod_cliente, $cod_empleado, $cod_elemento, $cantidad_elem, $valor_elem) {
    global $pdo;
    $
