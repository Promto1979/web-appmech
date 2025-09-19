<h1 class="mt-4">Gestión de Proveedores</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Proveedores</li>
</ol>
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-truck me-1"></i>
        Lista de Proveedores
        <a href="/proveedores/crear" class="btn btn-primary btn-sm float-end">Añadir Proveedor</a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Direccion</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proveedores as $proveedor): ?>
                <tr>
                    <td><?= htmlspecialchars($proveedor['nombre_proveedor']) ?></td>
                    <td><?= htmlspecialchars($proveedor['direccion'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($proveedor['telefono']) ?></td>
                    <td><?= htmlspecialchars($proveedor['correo']) ?></td>
                    <td>
                        <a href="/proveedores/editar/<?= $proveedor['id_proveedor'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="/proveedores/eliminar/<?= $proveedor['id_proveedor'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>