<?php
require_once __DIR__ . '/../../../config/conexion.php';
require_once(__DIR__ . '/funciones_proveedores.php');

// Conexión a la base de datos
$pdo = Conexion::Conectar();

if (isset($_GET['vista']) && $_GET['vista'] === 'crear') {
    include(__DIR__ . '/crear_proveedores.php');
    return;
}

// Obtener todos los proveedores
$proveedores = obtenerProveedores($pdo);
?>

<div class="container py-4">
    <h2 class="mb-4">Lista de Proveedores</h2>

    <a href="?modulo=proveedores&vista=crear" class="btn btn-primary mb-3">Agregar Nuevo Proveedor</a>

    <table class="table table-striped table-bordered">
        <thead class="table-grey-light">
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Correo Electrónico</th>
                <th>Dirección</th>
                <th>Nit</th>
                <th>Tipo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($proveedores)): ?>
                <tr>
                    <td colspan="5" class="text-center">No hay proveedores registrados.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($proveedores as $proveedor): ?>
                    <tr>
                        <td><?= htmlspecialchars($proveedor['nombre_proveedor']) ?></td>
                        <td><?= htmlspecialchars($proveedor['telefono']) ?></td>
                        <td><?= htmlspecialchars($proveedor['direccion']) ?></td>
                        <td><?= htmlspecialchars($proveedor['correo']) ?></td>
                        <td><?= htmlspecialchars($proveedor['nit']) ?></td>
                        <td><?= htmlspecialchars($proveedor['tipo_proveedor']) ?></td>
                        <td>
                            <a href="?modulo=proveedores&vista=editar&id=<?= $proveedor['id_proveedor'] ?>"
                                class="btn btn-warning btn-sm">Editar</a>
                            <a href="?modulo=proveedores&vista=eliminar&id=<?= $proveedor['id_proveedor'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Estás seguro de eliminar este proveedor?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>