<h1 class="mt-4">Asignar Servicios a <?= htmlspecialchars($empleado['nombre_empleado'] . ' ' . $empleado['apellido_empleado']) ?></h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="/panel">Panel</a></li>
    <li class="breadcrumb-item"><a href="/empleados">Empleados</a></li>
    <li class="breadcrumb-item active">Asignar</li>
</ol>

<div class="card">
    <div class="card-header"><i class="fas fa-tasks me-1"></i>Seleccione los servicios que puede realizar este empleado</div>
    <div class="card-body">
        <form action="/empleados/asignar" method="POST">
            <input type="hidden" name="id_empleado" value="<?= $empleado['id_empleado'] ?>">
            
            <div class="row">
                <?php foreach ($servicios as $servicio): ?>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="servicios[]" value="<?= $servicio['id_servicio'] ?>" id="servicio_<?= $servicio['id_servicio'] ?>"
                                <?php if (in_array($servicio['id_servicio'], $serviciosAsignados)) echo 'checked'; ?>>
                            <label class="form-check-label" for="servicio_<?= $servicio['id_servicio'] ?>">
                                <?= htmlspecialchars($servicio['nombre_servicio']) ?>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn btn-primary mt-4">Guardar Asignaciones</button>
            <a href="/empleados" class="btn btn-secondary mt-4">Cancelar</a>
        </form>
    </div>
</div>