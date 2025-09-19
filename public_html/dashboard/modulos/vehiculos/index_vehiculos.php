<?php
// Incluye primero el archivo de configuración
require_once __DIR__ . '/../../../config/config.php';

// Incluye el archivo de conexión en la raíz del proyecto
require_once __DIR__ . '/../../../conexion.php';

$pdo = Conexion::Conectar();

// Traer vehículos con su propietario
$sql = "SELECT v.id_vehiculo, v.placa, v.marca, v.modelo, v.anio, v.tipo_vehiculo,
               c.nombre_cliente AS propietario
        FROM vehiculos v
        INNER JOIN clientes c ON v.id_cliente = c.id_cliente
        ORDER BY v.id_vehiculo DESC";

$resultado = $pdo->query($sql);
?>

<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Vehículos</h5>
        <div class="d-flex gap-2">
            <a href="exportar_pdf.php" target="_blank" class="btn btn-danger btn-sm">
                📄 Exportar PDF
            </a>
            <a href="crear_vehiculo.php" class="btn btn-light btn-sm">
                <i class="fas fa-plus"></i> Nuevo Vehículo
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-light table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Placa</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>Tipo</th>
                        <th>Propietario</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($v = $resultado->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= $v['id_vehiculo'] ?></td>
                            <td><?= htmlspecialchars($v['placa']) ?></td>
                            <td><?= htmlspecialchars($v['marca']) ?></td>
                            <td><?= htmlspecialchars($v['modelo']) ?></td>
                            <td><?= htmlspecialchars($v['anio']) ?></td>
                            <td><?= htmlspecialchars($v['tipo_vehiculo']) ?></td>
                            <td><?= htmlspecialchars($v['propietario']) ?></td>
                            <td class="text-center">
                                <a href="editar_vehiculo.php?id=<?= $v['id_vehiculo'] ?>" 
                                   class="btn btn-warning btn-sm">Editar</a>
                                <a href="eliminar_vehiculo.php?id=<?= $v['id_vehiculo'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este vehículo?');">
                                   Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                    <?php if ($resultado->rowCount() === 0): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No hay vehículos registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>