<?php
// Incluir conexión
include('../includes/db.php');

/**
 * Registrar un nuevo servicio
 */
function registrar_servicio($nombre, $descripcion, $precio, $id_tipo_servicio, $estado) {
    global $pdo;

    $sql = "INSERT INTO maestro_servicios 
            (nombre_servicio, descripcion, precio, id_tipo_servicio, estado) 
            VALUES (:nombre, :descripcion, :precio, :id_tipo_servicio, :estado)";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':nombre' => $nombre,
        ':descripcion' => $descripcion,
        ':precio' => $precio,
        ':id_tipo_servicio' => $id_tipo_servicio,
        ':estado' => $estado
    ]);
}

/**
 * Obtener todos los servicios con su tipo
 */
function obtener_servicios() {
    global $pdo;

    $sql = "SELECT ms.id_servicio, ms.nombre_servicio, ms.descripcion, ms.precio, 
                   ts.nombre_servicio AS tipo_nombre, ms.estado
            FROM maestro_servicios ms
            INNER JOIN tipo_servicio ts ON ms.id_tipo_servicio = ts.id_tipo_servicio
            ORDER BY ms.id_servicio DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Obtener un servicio por ID
 */
function obtener_servicio($id_servicio) {
    global $pdo;

    $sql = "SELECT * FROM maestro_servicios WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id_servicio]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Actualizar un servicio
 */
function actualizar_servicio($id_servicio, $nombre, $descripcion, $precio, $id_tipo_servicio, $estado) {
    global $pdo;

    $sql = "UPDATE maestro_servicios 
            SET nombre_servicio = :nombre, descripcion = :descripcion, 
                precio = :precio, id_tipo_servicio = :id_tipo_servicio, estado = :estado
            WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':nombre' => $nombre,
        ':descripcion' => $descripcion,
        ':precio' => $precio,
        ':id_tipo_servicio' => $id_tipo_servicio,
        ':estado' => $estado,
        ':id' => $id_servicio
    ]);
}

/**
 * Eliminar un servicio
 */
function eliminar_servicio($id_servicio) {
    global $pdo;

    $sql = "DELETE FROM maestro_servicios WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([':id' => $id_servicio]);
}
?>