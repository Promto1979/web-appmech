<h1 class="mt-4">Historial de Servicios</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Historial de Servicios</li>
</ol>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-history me-1"></i> Lista de Servicios Realizados</span>
        <a href="<?= BASE_URL ?>historial-servicios/crear" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Nuevo Registro
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Vehículo</th>
                    <th>Servicio</th>
                    <th>Fecha</th>
                    <th>Costo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($historiales)): ?>
                    <?php foreach ($historiales as $h): ?>
                        <tr>
                            <td><?= htmlspecialchars($h['id_historial']) ?></td>
                            <td><?= htmlspecialchars($h['nombre_cliente']) ?></td>
                            <td><?= htmlspecialchars($h['placa_vehiculo']) ?></td>
                            <td><?= htmlspecialchars($h['nombre_servicio']) ?></td>
                            <td><?= htmlspecialchars($h['fecha']) ?></td>
                            <td>$<?= number_format($h['costo'], 2) ?></td>
                            <td><?= htmlspecialchars($h['estado']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>historial-servicios/editar/<?= $h['id_historial'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= BASE_URL ?>historial-servicios/eliminar/<?= $h['id_historial'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar este registro?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">No hay registros disponibles</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
