<h1 class="mt-4">Gestión de Servicios</h1>
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-wrench me-1"></i>Lista de Servicios
        <a href="/servicios/crear" class="btn btn-primary btn-sm float-end">Añadir Servicio</a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead><tr><th>Nombre</th><th>Tipo</th><th>Precio</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php foreach ($servicios as $servicio): ?>
                <tr>
                    <td><?= htmlspecialchars($servicio['nombre_servicio']) ?></td>
                    <td><?= htmlspecialchars($servicio['tipo']) ?></td>
                    <td>$<?= number_format($servicio['precio'], 2) ?></td>
                    <td>
                        <a href="/servicios/editar/<?= $servicio['id_servicio'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="/servicios/eliminar/<?= $servicio['id_servicio'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>