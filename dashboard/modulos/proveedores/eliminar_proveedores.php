<?php
require_once __DIR__ . '/../../../config/config.php';

// Verificamos que el id haya sido pasado correctamente
if (isset($_GET['id'])) {
    $id_proveedor = $_GET['id'];

    // Eliminamos el proveedor
    $sql = "DELETE FROM proveedores WHERE id_prov = :id_proveedor";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_proveedor' => $id_proveedor]);

    // Redirigimos después de eliminar
    header('Location: index.php');
    exit;
} else {
    echo "No se ha proporcionado un ID de proveedor.";
}
?>

