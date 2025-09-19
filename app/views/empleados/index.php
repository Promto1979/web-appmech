<h1 class="mt-4">Gestión de Empleados</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Empleados</li>
</ol>
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-user-tie me-1"></i>
        Lista de Empleados
        <a href="/empleados/crear" class="btn btn-primary btn-sm float-end">Añadir Empleado</a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Correo</th>
                    <th>Cargo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empleados as $empleado): ?>
                <tr>
                    <td><?= htmlspecialchars($empleado['id_empleado']) ?></td>
                    <td><?= htmlspecialchars($empleado['nombre_empleado'] . ' ' . $empleado['apellido_empleado']) ?></td>
                    <td><?= htmlspecialchars($empleado['correo']) ?></td>
                    <td><?= htmlspecialchars($empleado['cargo']) ?></td>
                    <td>
                        <a href="/empleados/editar/<?= $empleado['id_empleado'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="/empleados/eliminar/<?= $empleado['id_empleado'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>