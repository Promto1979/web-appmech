<h1 class="mt-4">Registrar Nueva Venta</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="/ventas">Ventas</a></li>
    <li class="breadcrumb-item active">Registrar</li>
</ol>

<div class="card">
    <div class="card-header">
        <i class="fas fa-plus-circle me-1"></i>
        Formulario de Nueva Venta
    </div>
    <div class="card-body">
        <form action="/ventas/guardar" method="POST">
            <div class="mb-3">
                <label for="id_cliente" class="form-label">Cliente</label>
                <select class="form-select" id="id_cliente" name="id_cliente" required>
                    <?php foreach ($clientes as $cliente): ?>
                        <option value="<?= $cliente['id_cliente'] ?>"><?= htmlspecialchars($cliente['nombre_cliente'] . ' ' . $cliente['apellido_cliente']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="id_tipo_venta" class="form-label">Tipo de Venta</label>
                <select class="form-select" id="id_tipo_venta" name="id_tipo_venta" required>
                    <option value="">Seleccione un tipo...</option>
                    <?php foreach ($tipos_venta as $tipo): ?>
                        <option value="<?= $tipo['id_tipo_venta'] ?>"><?= htmlspecialchars($tipo['nombre_venta']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="id_empleado" class="form-label">Empleado que Atiende</label>
                <select class="form-select" id="id_empleado" name="id_empleado" required>
                    <?php foreach ($empleados as $empleado): ?>
                        <option value="<?= $empleado['id_empleado'] ?>"><?= htmlspecialchars($empleado['nombre_empleado'] . ' ' . $empleado['apellido_empleado']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="total" class="form-label">Total</label>
                <input type="number" step="0.01" class="form-control" id="total" name="total" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Venta</button>
            <a href="/ventas" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>