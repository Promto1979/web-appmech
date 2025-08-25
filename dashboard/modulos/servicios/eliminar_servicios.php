<?php
// Incluir la conexión a la base de datos
include('../includes/db.php');

// Verificar que se ha pasado el ID del servicio
if (isset($_GET['id'])) {
    $id_servicio = $_GET['id'];

    // Eliminar el servicio
    $sql = "DELETE FROM maestro_servicios WHERE id_servicio = :id_servicio";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_servicio' => $id_servicio]);

    // Redirigir a la lista de servicios
    header("Location: index_servicios.php");
    exit();
} else {
    // Si no viene ID → volver al listado
    header("Location: index_servicios.php");
    exit();
}
?>