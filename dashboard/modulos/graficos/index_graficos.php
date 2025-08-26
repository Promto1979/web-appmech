<?php
require_once __DIR__ . '/../../../config/conexion.php';
$pdo = Conexion::Conectar();

// Estadísticas de ejemplo
$totalVentas = $pdo->query("SELECT COUNT(*) FROM ventas")->fetchColumn();
$totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$totalServicios = $pdo->query("SELECT COUNT(*) FROM maestro_servicios")->fetchColumn();
?>

<div class="row">
    <div class="col-md-4">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                Total Ventas: <?= $totalVentas ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">
                Clientes Registrados: <?= $totalClientes ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">
                Servicios Ofrecidos: <?= $totalServicios ?>
            </div>
        </div>
    </div>
</div>

<!-- Gráfico de ventas por mes -->
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-chart-bar me-1"></i>Ventas por Mes</div>
    <div class="card-body">
        <canvas id="ventasMensualesChart" width="100%" height="40"></canvas>
    </div>
</div>

<?php
// Datos de ejemplo para el gráfico
$data = $pdo->query("
    SELECT MONTH(fecha_venta) AS mes, COUNT(*) AS total
    FROM ventas
    GROUP BY mes
")->fetchAll(PDO::FETCH_ASSOC);

$meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
$labels = [];
$valores = [];

foreach ($meses as $i => $mesNombre) {
    $found = false;
    foreach ($data as $d) {
        if ((int) $d['mes'] === $i + 1) {
            $labels[] = $mesNombre;
            $valores[] = (int) $d['total'];
            $found = true;
            break;
        }
    }
    if (!$found) {
        $labels[] = $mesNombre;
        $valores[] = 0;
    }
}
?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        new Chart(document.getElementById("ventasMensualesChart"), {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Ventas',
                    backgroundColor: '#0d54beff',
                    borderColor: '#0d6efd',
                    data: <?= json_encode($valores) ?>
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });
    });
</script>