<h1 class="mt-4">Editar Empleado</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="/empleados">Empleados</a></li>
    <li class="breadcrumb-item active">Editar</li>
</ol>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-1"></i>Formulario de Edición de Empleado</div>
    <div class="card-body">
        <form action="/empleados/actualizar" method="POST">
            <input type="hidden" name="id_empleado" value="<?= htmlspecialchars($empleado['id_empleado']) ?>">
            <div class="mb-3"><label class="form-label">Nombre</label><input type="text" class="form-control" name="nombre_empleado" value="<?= htmlspecialchars($empleado['nombre_empleado']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Apellido</label><input type="text" class="form-control" name="apellido_empleado" value="<?= htmlspecialchars($empleado['apellido_empleado']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Documento</label><input type="text" class="form-control" name="documento_empleado" value="<?= htmlspecialchars($empleado['documento_empleado']) ?>"></div>
            <div class="mb-3"><label class="form-label">Correo</label><input type="email" class="form-control" name="correo" value="<?= htmlspecialchars($empleado['correo']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Teléfono</label><input type="text" class="form-control" name="telefono" value="<?= htmlspecialchars($empleado['telefono']) ?>"></div>
            <div class="mb-3"><label class="form-label">Cargo</label><input type="text" class="form-control" name="cargo" value="<?= htmlspecialchars($empleado['cargo']) ?>"></div>
            <button type="submit" class="btn btn-primary">Actualizar Empleado</button>
            <a href="/empleados" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>