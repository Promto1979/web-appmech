<?php
// Incluir conexión y funciones (ruta correcta)
require_once __DIR__ . '/../../../config/config.php';

// Incluye el archivo de conexión en la raíz del proyecto
require_once __DIR__ . '/../../../conexion.php';

// Incluye las funciones de proveedores
require_once __DIR__ . '/funciones_servicios.php';

// Crear la conexión con PDO
$pdo = Conexion::Conectar();

// ✅ Usar la función centralizada
$servicios = obtenerServicios($pdo);
?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-concierge-bell me-1"></i> Listado de Servicios</span>
        <div class="d-flex gap-2">
            <a href="crear_servicio.php" class="btn btn-light btn-sm">
                <i class="fas fa-plus"></i> Nuevo Servicio
            </a>
            <a href="../../indexdashboard.php" class="btn btn-light btn-sm">
                <i class="fas fa-home"></i> Panel Principal
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <?php if (!empty($servicios)): ?>
                <table class="table table-bordered table-hover table-striped w-100">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Servicio</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th class="text-end">Precio</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($servicios as $row): ?>
                            <tr class="text-center">
                                <td><?= htmlspecialchars($row['id_servicio']); ?></td>
                                <td><?= htmlspecialchars($row['nombre_servicio']); ?></td>
                                <td><?= htmlspecialchars($row['nombre_tipo']); ?></td>
                                <td><?= htmlspecialchars($row['descripcion']); ?></td>
                                <td class="text-end">$<?= number_format((float)$row['precio'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ((int)$row['estado'] === 1): ?>
                                        <span class="badge bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="editar_servicio.php?id=<?= urlencode($row['id_servicio']); ?>" 
                                       class="btn btn-warning btn-sm">Editar</a>
                                    <a href="eliminar_servicio.php?id=<?= urlencode($row['id_servicio']); ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Seguro que deseas eliminar este servicio?');">Eliminar</a>
                                    <?php if ((int)$row['estado'] === 1): ?>
                                        <a href="toggle_estado.php?id=<?= urlencode($row['id_servicio']); ?>&estado=0" 
                                           class="btn btn-outline-light btn-sm">Desactivar</a>
                                    <?php else: ?>
                                        <a href="toggle_estado.php?id=<?= urlencode($row['id_servicio']); ?>&estado=1" 
                                           class="btn btn-outline-light btn-sm">Activar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info text-center">No hay servicios registrados.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
