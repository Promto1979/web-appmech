<?php
require_once __DIR__ . '/../../../config/config.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM vehiculos WHERE id_vehiculo = :id");
    $stmt->execute([':id' => $_GET['id']]);
}

header("Location: index_vehiculos.php");
exit;