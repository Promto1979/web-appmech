<?php
// Incluir conexión y funciones (ruta correcta)
require_once __DIR__ . '/../../../config/conexion.php';
require_once __DIR__ . '/funciones_servicios.php';

// Crear la conexión con PDO
$pdo = Conexion::Conectar();

// ✅ Usar la función centralizada
$servicios = obtenerServicios($pdo);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Servicios</title>
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light text-dark">

<div class="container mt-5">
    <h2 class="text-center mb-4">Listado de Servicios</h2>

    <!-- Acciones superiores -->
    <!-- Acciones superiores -->
    <div class="d-flex gap-2 mb-3">
        <a href="crear_servicio.php" class="btn btn-success">Nuevo Servicio</a>
    <!-- Volver al panel -->
        <a href="../../../public/index.php" class="btn btn-secondary">Volver al Panel</a>
    </div>

    <div class="table-responsive">
        <table class="table table-light table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th class="text-end">Precio</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center" style="width: 220px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($servicios)): ?>
                    <?php foreach ($servicios as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_servicio']) ?></td>
                            <td><?= htmlspecialchars($row['nombre_servicio']) ?></td>
                            <td><?= htmlspecialchars($row['nombre_tipo']) ?></td>
                            <td><?= htmlspecialchars($row['descripcion']) ?></td>
                            <td class="text-end">
                                $<?= number_format((float)$row['precio'], 0, ',', '.') ?>
                            </td>
                            <td class="text-center">
                                <?php if ((int)$row['estado'] === 1): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="editar_servicio.php?id=<?= urlencode($row['id_servicio']) ?>" 
                                class="btn btn-warning btn-sm">Editar</a>

                                <a href="eliminar_servicio.php?id=<?= urlencode($row['id_servicio']) ?>" 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas eliminar este servicio?');">
                                Eliminar</a>

                                <!-- Activar/Desactivar -->
                                <?php if ((int)$row['estado'] === 1): ?>
                                    <a href="toggle_estado.php?id=<?= urlencode($row['id_servicio']) ?>&estado=0" 
                                    class="btn btn-outline-light btn-sm">Desactivar</a>
                                <?php else: ?>
                                    <a href="toggle_estado.php?id=<?= urlencode($row['id_servicio']) ?>&estado=1" 
                                    class="btn btn-outline-light btn-sm">Activar</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No hay servicios registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
