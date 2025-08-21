<?php
require_once(__DIR__ . '/../../../conexion.php');

// Función para obtener todos los clientes
function obtenerClientes($pdo) {
    $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener un cliente específico por ID
function obtenerClientePorId($pdo, $id) {
    $sql = "SELECT * FROM clientes WHERE id_cliente = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Función para agregar un nuevo cliente
function agregarCliente($pdo, $nombre, $correo, $telefono) {
    $sql = "INSERT INTO clientes (nombre_cliente, email_cliente, telefono_cliente) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nombre, $correo, $telefono]);
}

// Función para actualizar un cliente
function actualizarCliente($pdo, $id, $nombre, $correo, $telefono) {
    $sql = "UPDATE clientes SET nombre_cliente = ?, emaail_cliente = ?, telefono_cliente = ? WHERE id_cliente = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nombre, $correo, $telefono, $id]);
}

// Función para eliminar un cliente
function eliminarCliente($pdo, $id) {
    $sql = "DELETE FROM clientes WHERE id_cliente = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>

