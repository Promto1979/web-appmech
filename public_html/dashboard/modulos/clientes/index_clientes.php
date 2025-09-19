<?php
// Incluye primero el archivo de configuración
require_once __DIR__ . '/../../../config/config.php';

// Incluye el archivo de conexión en la raíz del proyecto
require_once __DIR__ . '/../../../conexion.php';
require_once __DIR__ . '/funciones.php';

// Crear conexión PDO desde la clase
$pdo = Conexion::Conectar();

// Consultar clientes
$clientes = [];
try {
    $sql = "SELECT id_cliente, nombre_cliente, correo, telefono 
            FROM clientes 
            ORDER BY id_cliente DESC";
    $stmt = $pdo->query($sql);
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $_SESSION['flash_error'] = "Error al cargar clientes: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - Sistema de Ventas</title>
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Listado de Clientes</h2>

    <div class="mb-3 text-end">
        <a href="exportar_pdf.php" target="_blank" class="btn btn-danger mb-3">📄 Exportar a PDF</a>
        <a href="../../index.php" class="btn btn-secondary mb-3">Volver al Panel</a>
        <a href="?modulo=clientes&vista=crear" class="btn btn-primary mb-3">➕ Agregar Nuevo Cliente</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($clientes)): ?>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?= htmlspecialchars($cliente['id_cliente']) ?></td>
                        <td><?= htmlspecialchars($cliente['nombre_cliente']) ?></td>
                        <td><?= htmlspecialchars($cliente['correo']) ?></td>
                        <td><?= htmlspecialchars($cliente['telefono']) ?></td>
                        <td>
                            <a href="editar.php?id=<?= $cliente['id_cliente'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                            <a href="eliminar.php?id=<?= $cliente['id_cliente'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar este cliente?');">🗑️ Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">⚠️ No hay clientes registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
