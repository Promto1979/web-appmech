<?php
require_once BASE_PATH . '/proyectomvc_mech/conexion.php';
$pdo = Conexion::Conectar();

function obtenerVentas($pdo) {
    $stmt = $pdo->query("SELECT * FROM ventas");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function crearVenta($pdo, $cliente, $empleado, $tipo_venta, $total) {
    $sql = "INSERT INTO ventas (id_cliente, id_empleado, id_tipo_venta, total_venta) VALUES (:cliente, :empleado, :tipo, :total)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'cliente' => $cliente,
        'empleado' => $empleado,
        'tipo' => $tipo_venta,
        'total' => $total
    ]);
}