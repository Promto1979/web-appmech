<?php

require_once __DIR__ . '/../../../config/config.php';

// Incluye el archivo de conexión en la raíz del proyecto
require_once __DIR__ . '/../../../conexion.php';

// Incluye las funciones de proveedores
require_once __DIR__ . '/funciones_venta.php'; // Ajusta la ruta según tu estructura

// Crear conexión PDO
$pdo = Conexion::Conectar();

// Inicializar $ventas por si falla la consulta
$ventas = [];

try {
    // Consulta de ventas con JOIN
    $stmt = $pdo->prepare("
        SELECT v.*, 
               c.nombre_cliente, c.apellido_cliente,
               e.nombre_empleado, e.apellido_empleado,
               tv.nombre_venta
        FROM ventas v
        JOIN clientes c ON v.id_cliente = c.id_cliente
        JOIN empleados e ON v.id_empleado = e.id_empleado
        JOIN tipo_venta tv ON v.id_tipo_venta = tv.id_tipo_venta
        ORDER BY v.fecha_venta DESC
    ");
    $stmt->execute();
    $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Manejo de error simple
    echo "<div class='alert alert-danger'>Error al cargar las ventas: " . $e->getMessage() . "</div>";
}
?>

<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fas fa-cash-register me-1"></i> Listado de Ventas</span>

            <div class="d-flex gap-2">
                <a href="?modulo=ventas&accion=nuevo" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Nueva Venta
                </a>

            <a href="index_ventas.php" class="btn btn-light btn-sm">
                <i class="fas fa-home"></i> Volver al Panel
            </a>
        </div>
    </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle">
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
                        <?php if(!empty($ventas)): ?>
                            <?php foreach($ventas as $venta): ?>
                                <tr class="text-center">
                                    <td><?= $venta['id_venta']; ?></td>
                                    <td><?= $venta['fecha_venta']; ?></td>
                                    <td><?= htmlspecialchars($venta['nombre_cliente'] . ' ' . $venta['apellido_cliente']); ?></td>
                                    <td><?= htmlspecialchars($venta['nombre_empleado'] . ' ' . $venta['apellido_empleado']); ?></td>
                                    <td><?= htmlspecialchars($venta['nombre_venta']); ?></td>
                                    <td>$<?= number_format($venta['subtotal'], 0, ',', '.'); ?></td>
                                    <td>$<?= number_format($venta['impuestos'], 0, ',', '.'); ?></td>
                                    <td><strong>$<?= number_format($venta['total_venta'], 0, ',', '.'); ?></strong></td>
                                    <td><?= ucfirst($venta['estado']); ?></td>
                                    <td>
                                        <a href="?modulo=ventas&accion=editar&id=<?= $venta['id_venta']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?modulo=ventas&accion=eliminar&id=<?= $venta['id_venta']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted">No hay ventas registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>