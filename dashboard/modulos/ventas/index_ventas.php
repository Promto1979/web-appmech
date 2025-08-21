<?php
require_once __DIR__ . '/../../../config/conexion.php';
$pdo = Conexion::Conectar();

$accion = $_GET['accion'] ?? '';
$id = $_GET['id'] ?? null;

// Cargar el módulo según la acción
if ($accion === 'nuevo') {
    include(__DIR__ . "../crear_ventas.php");
    return;
} elseif ($accion === 'editar' && $id) {
    include(__DIR__ . "../editar_venta.php");
    return;
} elseif ($accion === 'eliminar' && $id) {
    include(__DIR__ . "../eliminar_venta.php");
    return;
}

// Consulta de ventas con JOIN para obtener nombres
$stmt = $pdo->prepare("
    SELECT v.*, 
           c.nombre_cliente, 
           c.apellido_cliente,
           e.nombre_empleado, 
           e.apellido_empleado,
           tv.nombre_venta
    FROM ventas v
    JOIN clientes c ON v.id_cliente = c.id_cliente
    JOIN empleados e ON v.id_empleado = e.id_empleado
    JOIN tipo_venta tv ON v.id_tipo_venta = tv.id_tipo_venta
    ORDER BY v.fecha_venta DESC
");

$stmt->execute();
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-cash-register me-1"></i>Listado de Ventas</span>
        <a href="?modulo=ventas&accion=nuevo" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Nueva Venta
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <?php if (count($ventas) > 0): ?>
                <table class="table table-bordered table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Empleado</th>
                            <th>Tipo Venta</th>
                            <th>Subtotal</th>
                            <th>Impuestos</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas as $venta): ?>
                            <tr class="text-center">
                                <td><?= $venta['id_venta']; ?></td>
                                <td><?= $venta['fecha_venta']; ?></td>
                                <td><?= htmlspecialchars($venta['nombre_cliente']); ?></td>
                                <td><?= htmlspecialchars($venta['nombre_empleado']); ?></td>
                                <td><?= htmlspecialchars($venta['id_tipo_venta']); ?></td>
                                <td>$<?= number_format($venta['subtotal'], 0, ',', '.'); ?></td>
                                <td>$<?= number_format($venta['impuestos'], 0, ',', '.'); ?></td>
                                <td><strong>$<?= number_format($venta['total_venta'], 0, ',', '.'); ?></strong></td>
                                <td><?= ucfirst($venta['estado']); ?></td>
                                <td>
                                    <a href="?modulo=ventas&accion=editar&id=<?= $venta['id_venta']; ?>"
                                        class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?modulo=ventas&accion=eliminar&id=<?= $venta['id_venta']; ?>"
                                        class="btn btn-danger btn-sm" title="Eliminar"
                                        onclick="return confirm('¿Estás seguro de eliminar esta venta?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No hay ventas registradas.</div>
            <?php endif; ?>
        </div>
    </div>
</div>