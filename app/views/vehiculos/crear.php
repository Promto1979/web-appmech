<h1 class="mt-4">Añadir Nuevo Vehículo</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="/vehiculos">Vehículos</a></li>
    <li class="breadcrumb-item active">Añadir</li>
</ol>

<div class="card">
    <div class="card-header">
        <i class="fas fa-plus-circle me-1"></i>
        Formulario de Nuevo Vehículo
    </div>
    <div class="card-body">
        <form action="/vehiculos/guardar" method="POST">
            <div class="mb-3">
                <label for="id_cliente" class="form-label">Propietario (Cliente)</label>
                <select class="form-select" id="id_cliente" name="id_cliente" required>
                    <option value="">Seleccione un cliente...</option>
                    <?php foreach ($clientes as $cliente): ?>
                        <option value="<?= $cliente['id_cliente'] ?>"><?= htmlspecialchars($cliente['nombre_cliente'] . ' ' . $cliente['apellido_cliente']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
             <div class="mb-3">
                <label for="placa" class="form-label">Placa</label>
                <input type="text" class="form-control" id="placa" name="placa" required>
            </div>
             <div class="mb-3">
                <label for="marca" class="form-label">Marca</label>
                <input type="text" class="form-control" id="marca" name="marca">
            </div>
             <div class="mb-3">
                <label for="modelo" class="form-label">Modelo</label>
                <input type="text" class="form-control" id="modelo" name="modelo">
            </div>
             <div class="mb-3">
                <label for="anio" class="form-label">Año</label>
                <input type="number" class="form-control" id="anio" name="anio" min="1900" max="<?= date('Y') + 1 ?>">
            </div>
             <div class="mb-3">
                <label for="tipo_vehiculo" class="form-label">Tipo de Vehículo</label>
                <input type="text" class="form-control" id="tipo_vehiculo" name="tipo_vehiculo">
            </div>
            <button type="submit" class="btn btn-primary">Guardar Vehículo</button>
            <a href="/vehiculos" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>