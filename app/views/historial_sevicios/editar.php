<h1 class="mt-4">Editar Servicio</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>historial-servicios">Historial de Servicios</a></li>
    <li class="breadcrumb-item active">Editar</li>
</ol>

<div class="card">
    <div class="card-header"><i class="fas fa-edit me-1"></i>Formulario de Edición</div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>historial-servicios/actualizar" method="POST">
            <input type="hidden" name="id_historial" value="<?= htmlspecialchars($historial['id_historial']) ?>">

            <div class="mb-3">
                <label class="form-label">Cliente</label>
                <select name="id_cliente" class="form-control" required>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id_cliente'] ?>" <?= $c['id_cliente'] == $historial['id_cliente'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Vehículo</label>
                <select name="id_vehiculo" class="form-control" required>
                    <?php foreach ($vehiculos as $v): ?>
                        <option value="<?= $v['id_vehiculo'] ?>" <?= $v['id_vehiculo'] == $historial['id_vehiculo'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($v['placa']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Servicio</label>
                <select name="id_servicio" class="form-control" required>
                    <?php foreach ($servicios as $s): ?>
                        <option value="<?= $s['id_servicio'] ?>" <?= $s['id_servicio'] == $historial['id_servicio'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['nombre_servicio']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="<?= htmlspecialchars($historial['fecha']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control"><?= htmlspecialchars($historial['descripcion']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Costo</label>
                <input type="number" step="0.01" name="costo" class="form-control" value="<?= htmlspecialchars($historial['costo']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-control">
                    <option value="Pendiente" <?= $historial['estado'] == 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="En Proceso" <?= $historial['estado'] == 'En Proceso' ? 'selected' : '' ?>>En Proceso</option>
                    <option value="Finalizado" <?= $historial['estado'] == 'Finalizado' ? 'selected' : '' ?>>Finalizado</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="<?= BASE_URL ?>historial-servicios" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
