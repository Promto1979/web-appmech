<?php

// Se asume que BASE_PATH se define en un archivo central como index.php
// Ejemplo: define('BASE_PATH', __DIR__ . '/..');
require_once BASE_PATH . '/proyectomvc_mech/conexion.php';

// Es una buena práctica usar 'type hinting' para asegurar que el objeto es del tipo correcto.
// y también para el tipo de retorno esperado.
// Esto ayuda a prevenir errores y hace el código más claro.

/**
 * Obtiene todos los servicios con su tipo de servicio.
 * @param PDO $pdo Objeto de la conexión a la base de datos.
 * @return array Lista de todos los servicios.
 */
function obtenerServicios(PDO $pdo): array {
    $sql = "SELECT 
                ms.id_servicio,
                ms.nombre_servicio,
                ms.descripcion,
                ms.precio,
                ms.estado,
                ts.nombre_servicio AS nombre_tipo
            FROM maestro_servicios ms
            INNER JOIN tipo_servicio ts ON ts.id_tipo_servicio = ms.id_tipo_servicio
            ORDER BY ms.id_servicio DESC";
    
    // Para consultas SELECT sin parámetros, query() está bien.
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Obtiene un servicio específico por su ID.
 * @param PDO $pdo Objeto de la conexión a la base de datos.
 * @param int $id El ID del servicio a buscar.
 * @return array|false El servicio encontrado o false si no existe.
 */
function obtenerServicioPorId(PDO $pdo, int $id) {
    $sql = "SELECT * FROM maestro_servicios WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Crea un nuevo servicio en la base de datos.
 * @return bool True si fue exitoso, false en caso contrario.
 */
function crearServicio(PDO $pdo, string $nombre, string $descripcion, float $precio, int $id_tipo_servicio, int $estado = 1): bool {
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

/**
 * Actualiza un servicio existente.
 * @return bool True si fue exitoso, false en caso contrario.
 */
function actualizarServicio(PDO $pdo, int $id, string $nombre, string $descripcion, float $precio, int $id_tipo_servicio, int $estado): bool {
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

/**
 * Elimina un servicio por su ID.
 * @return bool True si fue exitoso, false en caso contrario.
 */
function eliminarServicio(PDO $pdo, int $id): bool {
    $sql = "DELETE FROM maestro_servicios WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['id' => $id]);
}

/**
 * Cambia el estado (activo/inactivo) de un servicio.
 * @return bool True si fue exitoso, false en caso contrario.
 */
function toggleEstadoServicio(PDO $pdo, int $id, int $estado): bool {
    $sql = "UPDATE maestro_servicios SET estado = :estado WHERE id_servicio = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'id' => $id,
        'estado' => $estado
    ]);
}

