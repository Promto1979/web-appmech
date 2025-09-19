<h1 class="mt-4">Añadir Nuevo Proveedor</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="/proveedores">Proveedores</a></li>
    <li class="breadcrumb-item active">Añadir</li>
</ol>
<div class="card">
    <div class="card-header"><i class="fas fa-plus-circle me-1"></i>Formulario de Nuevo Proveedor</div>
    <div class="card-body">
        <form action="/proveedores/guardar" method="POST">
            <div class="mb-3"><label class="form-label">Nombre del Proveedor</label><input type="text" class="form-control" name="nombre_proveedor" required></div>
            <div class="mb-3"><label class="form-label">Persona de Contacto</label><input type="text" class="form-control" name="contacto"></div>
            <div class="mb-3"><label class="form-label">Teléfono</label><input type="text" class="form-control" name="telefono"></div>
            <div class="mb-3"><label class="form-label">Correo</label><input type="email" class="form-control" name="correo"></div>
            <div class="mb-3"><label class="form-label">Dirección</label><textarea class="form-control" name="direccion"></textarea></div>
            <button type="submit" class="btn btn-primary">Guardar Proveedor</button>
            <a href="/proveedores" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>