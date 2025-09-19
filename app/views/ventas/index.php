<h1 class="mt-4">Gestión de Ventas</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Ventas</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-cash-register me-1"></i>
        Lista de Ventas
        <a href="/ventas/crear" class="btn btn-primary btn-sm float-end">Registrar Venta</a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Venta</th>
                    <th>Cliente</th>
                    <th>Empleado</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $venta): ?>
                <tr>
                    <td><?= htmlspecialchars($venta['id_venta']) ?></td>
                    <td><?= htmlspecialchars($venta['nombre_cliente'] . ' ' . $venta['apellido_cliente']) ?></td>
                    <td><?= htmlspecialchars($venta['nombre_empleado'] . ' ' . $venta['apellido_empleado']) ?></td>
                    <td><?= htmlspecialchars($venta['fecha_venta']) ?></td>
                    <td>$<?= number_format($venta['total'], 2) ?></td>
                    <td><?= htmlspecialchars($venta['estado']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
