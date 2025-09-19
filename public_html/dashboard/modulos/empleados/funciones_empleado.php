<?php
function obtenerEmpleados($pdo) {
    $sql = "SELECT * FROM empleados";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

