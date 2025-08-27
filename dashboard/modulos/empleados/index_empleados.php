<?php
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../config/conexion.php';
require_once('modulos/empleados/funciones_empleado.php');
$pdo = Conexion::Conectar();

if (isset($_GET['vista']) && $_GET['vista'] === 'registrar') {
    include('modulos/empleados/registrar_empleado.php');
    return;
}

$empleados = obtenerEmpleados($pdo);
?>

<h2 class="mb-4 text-light">Gestión de Empleados</h2>

<div class="mb-3">
    <a href="exportar_pdf.php" target="_blank" class="btn btn-danger mb-3">📄 Exportar a PDF</a>
    <a href="?modulo=empleados&vista=registrar" class="btn btn-success">+ Nuevo Empleado</a>
    <a href="../index.php" class="btn btn-secondary">← Volver al Panel</a>
</div>

<div class="table-responsive">
    <table class="table table-light table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Cargo Empleado</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($empleados) > 0): ?>
                <?php foreach ($empleados as $empleado): ?>
                    <tr>
                        <td><?= $empleado['id_empleado'] ?></td>
                        <td><?= htmlspecialchars($empleado['nombre_empleado']) ?></td>
                        <td><?= htmlspecialchars($empleado['cargo']) ?></td>
                        <td><?= htmlspecialchars($empleado['telefono']) ?></td>
                        <td>
                            <a href="editar_empleado.php?id=<?= $empleado['id_empleado'] ?>"
                                class="btn btn-warning btn-sm">Editar</a>
                            <a href="eliminar_empleado.php?id=<?= $empleado['id_empleado'] ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas eliminar este empleado?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No hay empleados registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>