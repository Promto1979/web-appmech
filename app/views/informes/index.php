<h1 class="mt-4">Generador de Informes</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Informes</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-file-invoice-dollar me-1"></i>
        Informe de Ventas por Rango de Fecha
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" name="fecha_inicio" required>
                </div>
                <div class="col-md-3">
                    <label for="fecha_fin" class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" name="fecha_fin" required>
                </div>
                <div class="col-md-6">
                    <button type="submit" formaction="/informes/ventas-html" class="btn btn-info">
                        <i class="fas fa-eye me-1"></i> Ver en Pantalla
                    </button>
                    <button type="submit" formaction="/informes/ventas-pdf" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-1"></i> Ver en PDF
                    </button>
                    <button type="submit" formaction="/informes/ventas-excel" class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Descargar Excel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>