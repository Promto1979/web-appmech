<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h5 class="mb-0">Servicios</h5>
        <a href="?modulo=servicios&accion=crear" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Nuevo Servicio
        </a>
    </div>
    <div class="card-body">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($servicios)): ?>
                <?php foreach ($servicios as $s): ?>
                    <tr>
                        <td><?= $s['id_servicio'] ?></td>
                        <td><?= htmlspecialchars($s['nombre_servicio']) ?></td>
                        <td><?= htmlspecialchars($s['descripcion']) ?></td>
                        <td>$<?= number_format($s['precio'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($s['tipo']) ?></td>
                        <td>
                            <?php if ($s['estado'] == 1): ?>
                                <span class="badge bg-success">Activo</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactivo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?modulo=servicios&accion=editar&id=<?= $s['id_servicio'] ?>" 
                               class="btn btn-warning btn-sm">
                               <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="?modulo=servicios&accion=eliminar&id=<?= $s['id_servicio'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar este servicio?');">
                               <i class="fas fa-trash"></i> Eliminar
                            </a>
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