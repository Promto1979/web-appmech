<?php
<?php
require_once __DIR__ . '/../../../config/config.php';

// Verificamos que el id haya sido pasado correctamente
if (isset($_GET['id'])) {
    $id_producto = $_GET['id'];

    // Eliminamos el producto
    $sql = "DELETE FROM maestro_ele WHERE cod_elemento = :id_producto";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_producto' => $id_producto]);

    // Redirigimos después de eliminar
    header('Location: index_productos.php');
    exit;
} else {
    echo "No se ha proporcionado un ID de producto.";
}
?>

