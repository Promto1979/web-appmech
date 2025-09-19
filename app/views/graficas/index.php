<h1 class="mt-4">Reportes Gráficos</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Gráficas</li>
</ol>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-1"></i>
                Servicios Más Populares
            </div>
            <div class="card-body"><canvas id="graficaServicios" width="100%" height="50"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-pie me-1"></i>
                Ventas por Empleado
            </div>
            <div class="card-body"><canvas id="graficaEmpleados" width="100%" height="50"></canvas></div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-1"></i>
                Top 5 Clientes con Más Vehículos
            </div>
            <div class="card-body"><canvas id="graficaClientes" width="100%" height="50"></canvas></div>
        </div>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    // Convertimos los datos de PHP a JavaScript de forma segura
    const serviciosLabels = <?= json_encode($serviciosLabels) ?>;
    const serviciosValores = <?= json_encode($serviciosValores) ?>;
    const empleadosLabels = <?= json_encode($empleadosLabels) ?>;
    const empleadosValores = <?= json_encode($empleadosValores) ?>;
    const clientesLabels = <?= json_encode($clientesLabels) ?>;
    const clientesValores = <?= json_encode($clientesValores) ?>;

    // Gráfica de Servicios
    const ctxServicios = document.getElementById('graficaServicios').getContext('2d');
    new Chart(ctxServicios, {
        type: 'bar',
        data: {
            labels: serviciosLabels,
            datasets: [{
                label: 'Cantidad de Servicios',
                data: serviciosValores,
                backgroundColor: 'rgba(0, 99, 132, 0.6)',
                borderColor: 'rgba(0, 99, 132, 1)',
                borderWidth: 1
            }]
        }
    });

    // Gráfica de Empleados
    const ctxEmpleados = document.getElementById('graficaEmpleados').getContext('2d');
    new Chart(ctxEmpleados, {
        type: 'doughnut',
        data: {
            labels: empleadosLabels,
            datasets: [{
                label: 'Ventas Realizadas',
                data: empleadosValores,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                ]
            }]
        }
    });

    // Gráfica de Clientes
    const ctxClientes = document.getElementById('graficaClientes').getContext('2d');
    new Chart(ctxClientes, {
        type: 'bar',
        data: {
            labels: clientesLabels,
            datasets: [{
                label: 'Cantidad de Vehículos',
                data: clientesValores,
                backgroundColor: 'rgba(153, 102, 255, 0.6)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1
            }]
        },
        options: { indexAxis: 'y' } // Barras horizontales
    });
});
</script>