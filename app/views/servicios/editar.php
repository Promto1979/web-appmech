<h1 class="mt-4">Editar Servicio</h1>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-1"></i>Formulario de Edición</div>
    <div class="card-body">
        <form action="/servicios/actualizar" method="POST">
            <input type="hidden" name="id_servicio" value="<?= htmlspecialchars($servicio['id_servicio']) ?>">
            <div class="mb-3"><label class="form-label">Nombre del Servicio</label><input type="text" class="form-control" name="nombre_servicio" value="<?= htmlspecialchars($servicio['nombre_servicio']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion"><?= htmlspecialchars($servicio['descripcion']) ?></textarea></div>
            <div class="mb-3"><label class="form-label">Precio</label><input type="number" step="0.01" class="form-control" name="precio" value="<?= htmlspecialchars($servicio['precio']) ?>" required></div>
            <div class="mb-3">
                <label for="id_tipo_servicio" class="form-label">Tipo de Servicio</label>
                <select class="form-select" id="id_tipo_servicio" name="id_tipo_servicio" required>
                    <?php foreach ($tipos as $tipo): ?>
                        <option value="<?= $tipo['id_tipo_servicio'] ?>" <?= ($tipo['id_tipo_servicio'] == $servicio['id_tipo_servicio']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($tipo['nombre_servicio']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
            <a href="/servicios" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>