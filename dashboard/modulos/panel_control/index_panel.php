<?php
require_once __DIR__ . '/../../../config/conexion.php';
// Ruta corregida
$pdo = Conexion::Conectar();

// Consultas para totales
$total_ventas = $pdo->query("SELECT COUNT(*) FROM ventas")->fetchColumn();
$total_clientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$total_vehiculos = $pdo->query("SELECT COUNT(*) FROM vehiculos")->fetchColumn();
$total_servicios = $pdo->query("SELECT COUNT(*) FROM maestro_servicios")->fetchColumn();

// Ventas por día del mes actual
$ventasPorDia = $pdo->query("
    SELECT DAY(fecha_venta) AS dia, COUNT(*) AS total
    FROM ventas 
    WHERE MONTH(fecha_venta) = MONTH(CURRENT_DATE())
        AND YEAR(fecha_venta) = YEAR(CURRENT_DATE())
    GROUP BY dia
    ORDER BY dia
")->fetchAll(PDO::FETCH_ASSOC);

// Preparar arrays para la gráfica
$dias = [];
$totales = [];
foreach ($ventasPorDia as $fila) {
    $dias[] = $fila['dia'];
    $totales[] = $fila['total'];
}
?>
<!-- Tarjetas de Totales y Gráfica (sin cambios) -->


<!-- Tarjetas de Totales -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">Total Ventas</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <h4><?= $total_ventas ?></h4>
                <a class="small text-white stretched-link" href="?modulo=ventas">Ver Detalles</a>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">Total Clientes</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <h4><?= $total_clientes ?></h4>
                <a class="small text-white stretched-link" href="?modulo=clientes">Ver Detalles</a>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">Total Vehículos</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <h4><?= $total_vehiculos ?></h4>
                <a class="small text-white stretched-link" href="?modulo=vehiculos">Ver Detalles</a>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">Total Servicios</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <h4><?= $total_servicios ?></h4>
                <a class="small text-white stretched-link" href="?modulo=servicios">Ver Detalles</a>
            </div>
        </div>
    </div>
</div>

<!-- Gráfica de Ventas del Mes Actual -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-chart-bar me-1"></i>
        Ventas por Día - Mes Actual
    </div>
    <div class="card-body">
        <canvas id="ventasChart" width="100%" height="40"></canvas>
    </div>
</div>

<!-- Script para la gráfica -->
<script>
    const dias = ['Día 1', 'Día 2', 'Día 3', 'Día 4'];
    const totales = [3, 5, 2, 6];

    const ctx = document.getElementById('ventasChart').getContext('2d');
    const ventasChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: dias,
            datasets: [{
                label: 'Cantidad de Ventas',
                data: totales,
                backgroundColor: '#072e72'
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>