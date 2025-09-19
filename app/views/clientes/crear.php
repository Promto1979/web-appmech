<h1 class="mt-4">Crear Nuevo Cliente</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="/clientes">Clientes</a></li>
    <li class="breadcrumb-item active">Crear</li>
</ol>

<div class="card">
    <div class="card-header">
        <i class="fas fa-user-plus me-1"></i>
        Formulario de Nuevo Cliente
    </div>
    <div class="card-body">
        <form action="/clientes/guardar" method="POST">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre_cliente" required>
            </div>
            <div class="mb-3">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido_cliente" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" id="email" name="correo">
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" class="form-control" id="telefono" name="telefono">
            </div>
            <button type="submit" class="btn btn-primary">Guardar Cliente</button>
            <a href="/clientes" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
