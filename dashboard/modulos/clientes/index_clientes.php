<?php
require_once __DIR__ . '/../../../config/conexion.php';

$pdo = Conexion::Conectar();

// Mostrar el formulario si se solicitó ?modulo=clientes&vista=crear
if (isset($_GET['vista']) && $_GET['vista'] === 'crear') {
    include(__DIR__ . '/crear.php');
    return;
}

// Continuar con la vista normal (tabla de clientes)
$stmt = $pdo->query("SELECT * FROM clientes");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC); // ← Esto faltaba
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
        <a href="../../public/index.php" class="btn btn-secondary mb-3">Volver al Panel</a>
        <a href="?modulo=clientes&vista=crear" class="btn btn-secondary mb-3">Agregar Nuevo Cliente</a>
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
                            <a href="editar.php?id=<?= $cliente['id_cliente'] ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="eliminar.php?id=<?= $cliente['id_cliente'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar este cliente?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No hay clientes registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
