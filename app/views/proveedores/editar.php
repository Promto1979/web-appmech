<h1 class="mt-4">Editar Proveedor</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="/proveedores">Proveedores</a></li>
    <li class="breadcrumb-item active">Editar</li>
</ol>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-1"></i>Formulario de Edición</div>
    <div class="card-body">
        <form action="/proveedores/actualizar" method="POST">
            <input type="hidden" name="id_proveedor" value="<?= htmlspecialchars($proveedor['id_proveedor']) ?>">
            <div class="mb-3"><label class="form-label">Nombre del Proveedor</label><input type="text" class="form-control" name="nombre_proveedor" value="<?= htmlspecialchars($proveedor['nombre_proveedor']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Persona de Contacto</label><input type="text" class="form-control" name="contacto" value="<?= htmlspecialchars($proveedor['contacto']) ?>"></div>
            <div class="mb-3"><label class="form-label">Teléfono</label><input type="text" class="form-control" name="telefono" value="<?= htmlspecialchars($proveedor['telefono']) ?>"></div>
            <div class="mb-3"><label class="form-label">Correo</label><input type="email" class="form-control" name="correo" value="<?= htmlspecialchars($proveedor['correo']) ?>"></div>
            <div class="mb-3"><label class="form-label">Dirección</label><textarea class="form-control" name="direccion"><?= htmlspecialchars($proveedor['direccion']) ?></textarea></div>
            <button type="submit" class="btn btn-primary">Actualizar Proveedor</button>
            <a href="/proveedores" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>