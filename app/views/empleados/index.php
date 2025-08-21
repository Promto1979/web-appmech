<h2>Listado de Empleados</h2>
<a href="index.php?controller=empleados&action=crear">Agregar Empleado</a>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Documento</th>
            <th>Tipo Doc</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Cargo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($empleados as $emp): ?>
        <tr>
            <td><?= $emp['id_empleado'] ?></td>
            <td><?= $emp['nombre_empleado'] ?></td>
            <td><?= $emp['apellido_empleado'] ?></td>
            <td><?= $emp['documento_empleado'] ?></td>
            <td><?= $emp['id_tipo_doc'] ?></td>
            <td><?= $emp['telefono'] ?></td>
            <td><?= $emp['correo'] ?></td>
            <td><?= $emp['cargo'] ?></td>
            <td>
                <a href="index.php?controller=empleados&action=editar&id=<?= $emp['id_empleado'] ?>">Editar</a>
                <a href="index.php?controller=empleados&action=eliminar&id=<?= $emp['id_empleado'] ?>" onclick="return confirm('¿Eliminar este empleado?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
