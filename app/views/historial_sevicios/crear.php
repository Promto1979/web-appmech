<h1 class="mt-4">Registrar Servicio</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>historial-servicios">Historial de Servicios</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
</ol>

<div class="card">
    <div class="card-header"><i class="fas fa-plus me-1"></i>Formulario de Registro</div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>historial-servicios/guardar" method="POST">
            <div class="mb-3">
                <label class="form-label">Cliente</label>
                <select name="id_cliente" class="form-control" required>
                    <option value="">Seleccione un cliente</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id_cliente'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Vehículo</label>
                <select name="id_vehiculo" class="form-control" required>
                    <option value="">Seleccione un vehículo</option>
                    <?php foreach ($vehiculos as $v): ?>
                        <option value="<?= $v['id_vehiculo'] ?>"><?= htmlspecialchars($v['placa']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Servicio</label>
                <select name="id_servicio" class="form-control" required>
                    <option value="">Seleccione un servicio</option>
                    <?php foreach ($servicios as $s): ?>
                        <option value="<?= $s['id_servicio'] ?>"><?= htmlspecialchars($s['nombre_servicio']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Costo</label>
                <input type="number" step="0.01" name="costo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-control">
                    <option value="Pendiente">Pendiente</option>
                    <option value="En Proceso">En Proceso</option>
                    <option value="Finalizado">Finalizado</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="<?= BASE_URL ?>historial-servicios" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
