<h1 class="mt-4">Añadir Nuevo Servicio</h1>
<div class="card">
    <div class="card-header"><i class="fas fa-plus-circle me-1"></i>Formulario de Nuevo Servicio</div>
    <div class="card-body">
        <form action="/servicios/guardar" method="POST">
            <div class="mb-3"><label class="form-label">Nombre del Servicio</label><input type="text" class="form-control" name="nombre_servicio" required></div>
            <div class="mb-3"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion"></textarea></div>
            <div class="mb-3"><label class="form-label">Precio</label><input type="number" step="0.01" class="form-control" name="precio" required></div>
            <div class="mb-3">
                <label for="id_tipo_servicio" class="form-label">Tipo de Servicio</label>
                <select class="form-select" id="id_tipo_servicio" name="id_tipo_servicio" required>
                    <?php foreach ($tipos as $tipo): ?>
                        <option value="<?= $tipo['id_tipo_servicio'] ?>"><?= htmlspecialchars($tipo['nombre_servicio']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Servicio</button>
            <a href="/servicios" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>