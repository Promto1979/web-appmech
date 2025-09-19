<h1 class="mt-4">Resultados del Informe de Ventas</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="/informes">Informes</a></li>
    <li class="breadcrumb-item active">Resultados</li>
</ol>
<p>Mostrando resultados desde <strong><?= htmlspecialchars($fechaInicio) ?></strong> hasta <strong><?= htmlspecialchars($fechaFin) ?></strong>.</p>
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-table me-1"></i>Ventas</div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr><th>ID Venta</th><th>Fecha</th><th>Cliente</th><th>Empleado</th><th>Total</th></tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $fila): ?>
                <tr>
                    <td><?= htmlspecialchars($fila['id_venta']) ?></td>
                    <td><?= htmlspecialchars($fila['fecha_venta']) ?></td>
                    <td><?= htmlspecialchars($fila['cliente']) ?></td>
                    <td><?= htmlspecialchars($fila['empleado']) ?></td>
                    <td>$<?= number_format($fila['total'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>