<?php
require_once __DIR__ . '/../../../conexion.php';
$pdo = Conexion::Conectar();

// Total facturado
$totalFacturado = $pdo->query("SELECT SUM(valor_total) FROM detalle_factura")->fetchColumn() ?? 0;

// Cantidad de vehículos atendidos
$vehiculosAtendidos = $pdo->query("
    SELECT COUNT(DISTINCT id_vehiculo) 
    FROM historial_servicios
")->fetchColumn() ?? 0;

// Cantidad de clientes
$totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn() ?? 0;

// Cantidad de servicios realizados
$totalServicios = $pdo->query("SELECT COUNT(*) FROM historial_servicios")->fetchColumn() ?? 0;
?>

<div class="row">
    <div class="col-md-3">
        <div class="card bg-success text-white mb-4 text-center">
            <div class="card-body">
                <h5>Total Facturado</h5>
                <p class="fs-4">$<?= number_format($totalFacturado, 0, ',', '.') ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white mb-4 text-center">
            <div class="card-body">
                <h5>Vehículos Atendidos</h5>
                <p class="fs-4"><?= $vehiculosAtendidos ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white mb-4 text-center">
            <div class="card-body">
                <h5>Clientes Registrados</h5>
                <p class="fs-4"><?= $totalClientes ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white mb-4 text-center">
            <div class="card-body">
                <h5>Servicios Realizados</h5>
                <p class="fs-4"><?= $totalServicios ?></p>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mb-4">
    <a href="exportar_reportes_excel.php" class="btn btn-success">📄 Exportar Excel</a>
    <a href="exportar_reportes_pdf.php" class="btn btn-danger">🖨 Exportar PDF</a>
</div>
