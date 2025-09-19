<h1 class="mt-4">Panel de Control</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Resumen</li>
</ol>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h4>Ventas de Hoy</h4>
                <h3 class="display-5"><?= $ventas_hoy ?></h3>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h4>Ingresos de Hoy</h4>
                <h3 class="display-5">$<?= number_format($ingresos_hoy, 0) ?></h3>
            </div>
        </div>
    </div>
    </div>

<div class="row">
    <div class="col-xl-12">
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-rocket me-1"></i>Accesos Directos</div>
            <div class="card-body">
                <a href="/ventas/crear" class="btn btn-lg btn-primary me-2">
                    <i class="fas fa-plus-circle me-1"></i> Registrar Venta
                </a>
                <a href="/clientes/crear" class="btn btn-lg btn-secondary me-2">
                    <i class="fas fa-user-plus me-1"></i> Añadir Cliente
                </a>
                <a href="/vehiculos/crear" class="btn btn-lg btn-info">
                    <i class="fas fa-car me-1"></i> Añadir Vehículo
                </a>
            </div>
        </div>
    </div>
</div>