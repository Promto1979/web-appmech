<?php
function obtenerProveedores($pdo) {
    $sql = "SELECT * FROM proveedores";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

