<?php
require '../../../vendor/autoload.php';
require_once('../config/conexion.php');
$pdo = Conexion::Conectar();

$fecha_inicio = $_POST['fecha_inicio'] ?? '';
$fecha_fin = $_POST['fecha_fin'] ?? '';
$ventas = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'generar') {
        $sql = "SELECT 
                    v.id_venta, 
                    v.fecha_venta, 
                    c.nombre_cliente, 
                    e.nombre_empleado, 
                    t.nombre_venta AS tipo_venta, 
                    v.total_venta
                FROM ventas v
                JOIN clientes c ON v.id_cliente = c.id_cliente
                JOIN empleados e ON v.id_empleado = e.id_empleado
                JOIN tipo_venta t ON v.id_tipo_venta = t.id_tipo_venta
                WHERE (:fecha_inicio = '' OR v.fecha_venta >= :fecha_inicio)
                  AND (:fecha_fin = '' OR v.fecha_venta <= :fecha_fin)
                ORDER BY v.fecha_venta DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':fecha_inicio', $fecha_inicio);
        $stmt->bindParam(':fecha_fin', $fecha_fin);
        $stmt->execute();
        $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">📊 Reporte de Ventas</h2>
    <div class="d-flex justify-content-between mb-3">
        <a href="?modulo=panel" class="btn btn-secondary">⬅ Volver al Panel</a>
    </div>

    <form action="?modulo=reportes" method="POST" class="card card-body bg-dark text-light mb-4">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
                <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="<?= htmlspecialchars($fecha_inicio) ?>">
            </div>
            <div class="col-md-3">
                <label for="fecha_fin" class="form-label">Fecha de Fin</label>
                <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="<?= htmlspecialchars($fecha_fin) ?>">
            </div>

            <div class="col-md-2 text-center">
                <button type="submit" name="accion" value="generar" class="btn btn-primary w-100" title="Generar Reporte">
                    <i class="bi bi-bar-chart-line-fill"></i> Generar
                </button>
            </div>

            <div class="col-md-2 text-center">
                <!-- Cambiamos el botón Excel por un link que apunta a exportar_excel.php -->
                <a href="exportar_excel.php?fecha_inicio=<?= urlencode($fecha_inicio) ?>&fecha_fin=<?= urlencode($fecha_fin) ?>" class="btn btn-success w-100" title="Exportar a Excel">
                    <i class="bi bi-file-earmark-excel-fill"></i> Excel
                </a>
            </div>

            <div class="col-md-2 text-center">
                <?php if ($fecha_inicio && $fecha_fin): ?>
                    <a href="exportar_pdf.php?fecha_inicio=<?= urlencode($fecha_inicio) ?>&fecha_fin=<?= urlencode($fecha_fin) ?>" target="_blank" class="btn btn-danger w-100" title="Previsualizar PDF">
                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                    </a>
                <?php else: ?>
                    <button type="button" class="btn btn-danger w-100" disabled title="Selecciona fechas para previsualizar PDF">
                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $fecha_inicio && $fecha_fin): ?>
        <?php if (!empty($ventas)): ?>
            <h5 class="text-center">Resultados entre <?= htmlspecialchars($fecha_inicio) ?> y <?= htmlspecialchars($fecha_fin) ?></h5>

            <div class="table-responsive">
                <table class="table table-light table-striped table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Nro. Factura</th>
                            <th>Fecha de Venta</th>
                            <th>Cliente</th>
                            <th>Empleado</th>
                            <th>Tipo de Venta</th>
                            <th class="text-end">Total Venta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas as $venta): ?>
                            <tr>
                                <td><?= htmlspecialchars($venta['id_venta']) ?></td>
                                <td><?= htmlspecialchars($venta['fecha_venta']) ?></td>
                                <td><?= htmlspecialchars($venta['nombre_cliente']) ?></td>
                                <td><?= htmlspecialchars($venta['nombre_empleado']) ?></td>
                                <td><?= htmlspecialchars($venta['tipo_venta']) ?></td>
                                <td class="text-end">$<?= number_format($venta['total_venta'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">No se encontraron ventas en el rango seleccionado.</div>
        <?php endif; ?>
    <?php endif; ?>
</div>
