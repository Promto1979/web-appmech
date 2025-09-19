<?php
require_once __DIR__ . '/../../../libs/vendor/autoload.php';

require_once __DIR__ . '/../../../conexion.php';

$pdo = Conexion::Conectar();

// Estadísticas
$totalVentas = $pdo->query("SELECT COUNT(*) FROM ventas")->fetchColumn();
$totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$totalServicios = $pdo->query("SELECT COUNT(*) FROM maestro_servicios")->fetchColumn();
?>

<div class="container py-4"> <!-- Agregado container para mantener márgenes -->
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body text-center">
                    <h5>Total Ventas</h5>
                    <p class="fs-4 mb-0"><?= $totalVentas ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white h-100">
                <div class="card-body text-center">
                    <h5>Clientes Registrados</h5>
                    <p class="fs-4 mb-0"><?= $totalClientes ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white h-100">
                <div class="card-body text-center">
                    <h5>Servicios Ofrecidos</h5>
                    <p class="fs-4 mb-0"><?= $totalServicios ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de ventas por mes -->
    <div class="card mt-4">
        <div class="card-header"><i class="fas fa-chart-bar me-1"></i> Ventas por Mes</div>
        <div class="card-body" style="position: relative; height: 400px;">
            <canvas id="ventasMensualesChart" class="w-100 h-100"></canvas>
        </div>
    </div>
</div>

<?php
// Datos para gráfico
$data = $pdo->query("
    SELECT MONTH(fecha_venta) AS mes, COUNT(*) AS total
    FROM ventas
    GROUP BY mes
")->fetchAll(PDO::FETCH_ASSOC);

$meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
$labels = [];
$valores = [];

foreach ($meses as $i => $mesNombre) {
    $found = false;
    foreach ($data as $d) {
        if ((int)$d['mes'] === $i + 1) {
            $labels[] = $mesNombre;
            $valores[] = (int)$d['total'];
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
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById("ventasMensualesChart").getContext("2d");
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Ventas',
                data: <?= json_encode($valores) ?>,
                backgroundColor: '#0d54be',
                borderColor: '#0d6efd',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>