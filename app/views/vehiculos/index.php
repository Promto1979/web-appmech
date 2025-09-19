<h1 class="mt-4">Gestión de Vehículos</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Vehículos</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-car me-1"></i>
        Lista de Vehículos
        <a href="<?= BASE_URL ?>vehiculos/crear" class="btn btn-primary btn-sm float-end">Añadir Vehículo</a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Propietario</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehiculos as $vehiculo): ?>
                <tr>
                    <td><?= htmlspecialchars($vehiculo['placa']) ?></td>
                    <td><?= htmlspecialchars($vehiculo['marca']) ?></td>
                    <td><?= htmlspecialchars($vehiculo['modelo']) ?></td>
                    <td><?= htmlspecialchars($vehiculo['anio']) ?></td>
                    <td><?= htmlspecialchars($vehiculo['nombre_cliente'] . ' ' . $vehiculo['apellido_cliente']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>vehiculos/editar/<?= $vehiculo['id_vehiculo'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= BASE_URL ?>vehiculos/eliminar/<?= $vehiculo['id_vehiculo'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>