<?php
function obtenerProductos($pdo) {
    $sql = "SELECT * FROM maestro_ele";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
