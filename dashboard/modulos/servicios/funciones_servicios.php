<?php
// ✅ Incluir conexión (ruta correcta)
require_once __DIR__ . '/../../../config/conexion.php';

// ✅ Crear la conexión PDO
$pdo = Conexion::Conectar();

/* ============================
   📌 FUNCIONES DE SERVICIOS
   ============================ */

// Obtener todos los servicios con su tipo
function obtenerServicios($pdo) {
    $sql = "SELECT 
                ms.id_servicio,
                ms.nombre_servicio,
                ms.descripcion,
                ms.precio,
                ms.estado,
                ts.nombre_servicio AS nombre_tipo
            FROM maestro_servicios ms
            INNER JOIN tipo_servicio ts 
                ON ts.id_tipo_servicio = ms.id_tipo_servicio
            ORDER BY ms.id_servicio DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Obtener un servicio por ID
function obtenerServicioPorId($pdo, $id) {
    $sql = "SELECT * FROM maestro_servicios WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Crear servicio
function crearServicio($pdo, $nombre, $descripcion, $precio, $id_tipo_servicio, $estado = 1) {
    $sql = "INSERT INTO maestro_servicios (nombre_servicio, descripcion, precio, id_tipo_servicio, estado) 
            VALUES (:nombre, :descripcion, :precio, :tipo, :estado)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'precio' => $precio,
        'tipo' => $id_tipo_servicio,
        'estado' => $estado
    ]);
}

// Actualizar servicio
function actualizarServicio($pdo, $id, $nombre, $descripcion, $precio, $id_tipo_servicio, $estado) {
    $sql = "UPDATE maestro_servicios 
            SET nombre_servicio = :nombre, descripcion = :descripcion, precio = :precio, 
                id_tipo_servicio = :tipo, estado = :estado 
            WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'id' => $id,
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'precio' => $precio,
        'tipo' => $id_tipo_servicio,
        'estado' => $estado
    ]);
}

// Eliminar servicio
function eliminarServicio($pdo, $id) {
    $sql = "DELETE FROM maestro_servicios WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['id' => $id]);
}

// Cambiar estado (activar/desactivar)
function toggleEstadoServicio($pdo, $id, $estado) {
    $sql = "UPDATE maestro_servicios SET estado = :estado WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'id' => $id,
        'estado' => $estado
    ]);
}