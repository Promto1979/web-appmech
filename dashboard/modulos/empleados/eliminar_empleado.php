<?php
require_once __DIR__ . '/../../../config/config.php';

// Verificamos que el id haya sido pasado correctamente
if (isset($_GET['id'])) {
    $id_empleado = $_GET['id'];

    // Eliminamos el empleado
    $sql = "DELETE FROM empleado WHERE id_empleado = :id_empleado";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_empleado' => $id_empleado]);

    // Redirigimos después de eliminar
    header('Location: index.php');
    exit;
} else {
    echo "No se ha proporcionado un ID de empleado.";
}
?>

