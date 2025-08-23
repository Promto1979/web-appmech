<?php
// Incluir la conexión a la base de datos
include('../includes/db.php');

// Verificar que se ha pasado el ID de la venta
if (isset($_GET['id'])) {
    $id_venta = $_GET['id'];

    // Eliminar la venta
    $sql = "DELETE FROM ventas WHERE nro_factura = :nro_factura";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nro_factura' => $id_venta]);

    // Redirigir a la página de ventas
    header("Location: index_ventas.php");
    exit();
}
?>
