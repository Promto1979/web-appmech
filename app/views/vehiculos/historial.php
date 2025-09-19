<h1 class="mt-4">Historial del Vehículo: <?= htmlspecialchars($vehiculo['placa']) ?></h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>vehiculos">Vehículos</a></li>
    <li class="breadcrumb-item active">Historial</li>
</ol>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-history me-1"></i>Registros de Servicio</div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Servicio Realizado</th>
                    <th>Kilometraje</th>
                    <th>Descripción / Notas</th>
                    <th>Venta N°</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($historial)): ?>
                    <tr><td colspan="5">No hay registros en el historial para este vehículo.</td></tr>
                <?php else: ?>
                    <?php foreach ($historial as $registro): ?>
                    <tr>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($registro['fecha_realizacion']))) ?></td>
                        <td><?= htmlspecialchars($registro['nombre_servicio']) ?></td>
                        <td><?= htmlspecialchars($registro['kilometraje'] ? number_format($registro['kilometraje']) . ' km' : 'N/A') ?></td>
                        <td><?= htmlspecialchars($registro['descripcion']) ?></td>
                        <td><a href="<?= BASE_URL ?>ventas/ver/<?= $registro['id_venta'] ?>">Ver Venta #<?= $registro['id_venta'] ?></a></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>