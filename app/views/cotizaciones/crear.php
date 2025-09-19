<h1 class="mt-4">Crear Nueva Cotización</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>cotizaciones">Cotizaciones</a></li>
    <li class="breadcrumb-item active">Crear</li>
</ol>

<div class="card">
    <div class="card-header"><i class="fas fa-plus-circle me-1"></i> Formulario de Nueva Cotización</div>
    <div class="card-body">
        <form id="formCotizacion" action="<?= BASE_URL ?>cotizaciones/guardar" method="POST">
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="id_cliente" class="form-label">1. Seleccionar Cliente</label>
                    <select class="form-select" id="id_cliente" name="id_cliente" required>
                        <option value="">Seleccione un cliente...</option>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?= $cliente['id_cliente'] ?>"><?= htmlspecialchars($cliente['nombre_cliente'] . ' ' . $cliente['apellido_cliente']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="id_vehiculo" class="form-label">2. Seleccionar Vehículo</label>
                    <select class="form-select" id="id_vehiculo" name="id_vehiculo" disabled>
                        <option value="">Primero elija un cliente</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="id_empleado" class="form-label">Empleado que Atiende</label>
                    <select class="form-select" id="id_empleado" name="id_empleado" required>
                        <option value="">Seleccione un empleado...</option>
                        <?php foreach ($empleados as $empleado): ?>
                            <option value="<?= $empleado['id_empleado'] ?>"><?= htmlspecialchars($empleado['nombre_empleado'] . ' ' . $empleado['apellido_empleado']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <hr>
            
            <h4>Añadir Servicios a la Cotización</h4>
            <div class="row align-items-end mb-3">
                <div class="col-md-5">
                    <label for="selectServicio" class="form-label">1. Seleccionar Servicio</label>
                    <select class="form-select" id="selectServicio">
                        <option value="">Seleccione un servicio...</option>
                        <?php foreach ($servicios as $servicio): ?>
                            <option value="<?= $servicio['id_servicio'] ?>" data-precio="<?= $servicio['precio'] ?>" data-nombre="<?= htmlspecialchars($servicio['nombre_servicio']) ?>">
                                <?= htmlspecialchars($servicio['nombre_servicio']) ?> ($<?= number_format($servicio['precio'], 2) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="selectEmpleadoServicio" class="form-label">2. Asignar a Empleado</label>
                    <select class="form-select" id="selectEmpleadoServicio" disabled>
                        <option value="">Primero elija un servicio</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" id="btnAnadirServicio" class="btn btn-info w-100">Añadir</button>
                </div>
            </div>

            <h5>Servicios y Asignaciones</h5>
            <table class="table table-bordered">
                <thead><tr><th>Servicio</th><th>Empleado Asignado</th><th>Precio</th><th>Acción</th></tr></thead>
                <tbody id="tablaServiciosVenta"></tbody>
            </table>

            <div class="row justify-content-end">
                <div class="col-md-5">
                    <table class="table">
                        <tbody>
                            <tr>
                                <th>Subtotal (Sin IVA):</th>
                                <td class="text-end">$<span id="subtotalTexto">0.00</span></td>
                            </tr>
                            <tr>
                                <th>IVA (19%):</th>
                                <td class="text-end">$<span id="ivaTexto">0.00</span></td>
                            </tr>
                            <tr>
                                <th>Descuento:</th>
                                <td class="text-end">
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" id="descuentoInput" name="descuento" class="form-control text-end" value="0">
                                    </div>
                                </td>
                            </tr>
                            <tr class="fw-bold fs-5">
                                <th>Total Cotizado:</th>
                                <td class="text-end">$<span id="totalVentaTexto">0.00</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <input type="hidden" id="subtotal" name="subtotal" value="0">
            <input type="hidden" id="iva" name="iva" value="0">
            <input type="hidden" id="total" name="total" value="0">
            <input type="hidden" name="estado" value="Borrador">
            
            <button type="submit" class="btn btn-primary mt-3">Guardar Cotización</button>
            <a href="<?= BASE_URL ?>cotizaciones" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectCliente = document.getElementById('id_cliente');
    const selectVehiculo = document.getElementById('id_vehiculo');
    const selectServicio = document.getElementById('selectServicio');
    const selectEmpleadoServicio = document.getElementById('selectEmpleadoServicio');
    const btnAnadirServicio = document.getElementById('btnAnadirServicio');
    const tablaServiciosVenta = document.getElementById('tablaServiciosVenta');
    const descuentoInput = document.getElementById('descuentoInput');
    const subtotalTexto = document.getElementById('subtotalTexto');
    const ivaTexto = document.getElementById('ivaTexto');
    const totalVentaTexto = document.getElementById('totalVentaTexto');
    const subtotalHidden = document.getElementById('subtotal');
    const ivaHidden = document.getElementById('iva');
    const totalHidden = document.getElementById('total');

    function recalcularTodo() {
        let subtotal = 0;
        tablaServiciosVenta.querySelectorAll('tr').forEach(fila => {
            subtotal += parseFloat(fila.dataset.precio);
        });
        const iva = subtotal * 0.19;
        const descuento = parseFloat(descuentoInput.value) || 0;
        const totalFinal = subtotal + iva - descuento;
        subtotalTexto.textContent = subtotal.toFixed(2);
        ivaTexto.textContent = iva.toFixed(2);
        totalVentaTexto.textContent = totalFinal.toFixed(2);
        subtotalHidden.value = subtotal.toFixed(2);
        ivaHidden.value = iva.toFixed(2);
        totalHidden.value = totalFinal.toFixed(2);
    }

    selectCliente.addEventListener('change', async function() {
        const idCliente = this.value;
        selectVehiculo.innerHTML = '<option value="">Cargando...</option>';
        selectVehiculo.disabled = true;

        if (idCliente) {
            try {
                const response = await fetch(`<?= BASE_URL ?>api/vehiculos-por-cliente/${idCliente}`);
                if (!response.ok) throw new Error('Error de red');
                const vehiculos = await response.json();
                
                selectVehiculo.innerHTML = '<option value="">Seleccione un vehículo...</option>';
                if (vehiculos.length > 0) {
                    vehiculos.forEach(vehiculo => {
                        const option = document.createElement('option');
                        option.value = vehiculo.id_vehiculo;
                        option.textContent = `${vehiculo.placa} - ${vehiculo.marca}`;
                        selectVehiculo.appendChild(option);
                    });
                    selectVehiculo.disabled = false;
                } else {
                    selectVehiculo.innerHTML = '<option value="">Este cliente no tiene vehículos</option>';
                }
            } catch (error) {
                console.error('Error al cargar vehículos:', error);
                selectVehiculo.innerHTML = '<option value="">Error al cargar</option>';
            }
        } else {
            selectVehiculo.innerHTML = '<option value="">Primero elija un cliente</option>';
        }
    });

    selectServicio.addEventListener('change', async function() {
        const idServicio = this.value;
        selectEmpleadoServicio.innerHTML = '<option value="">Cargando...</option>';
        selectEmpleadoServicio.disabled = true;

        if (idServicio) {
            try {
                const response = await fetch(`<?= BASE_URL ?>api/empleados-por-servicio/${idServicio}`);
                if (!response.ok) throw new Error('Error de red');
                const empleados = await response.json();
                
                selectEmpleadoServicio.innerHTML = '<option value="">Seleccione un empleado...</option>';
                if (empleados.length > 0) {
                    empleados.forEach(empleado => {
                        const option = document.createElement('option');
                        option.value = empleado.id_empleado;
                        option.textContent = `${empleado.nombre_empleado} ${empleado.apellido_empleado}`;
                        selectEmpleadoServicio.appendChild(option);
                    });
                    selectEmpleadoServicio.disabled = false;
                } else {
                    selectEmpleadoServicio.innerHTML = '<option value="">No hay empleados asignados</option>';
                }
            } catch (error) {
                console.error('Error al cargar empleados:', error);
                selectEmpleadoServicio.innerHTML = '<option value="">Error al cargar</option>';
            }
        } else {
             selectEmpleadoServicio.innerHTML = '<option value="">Primero elija un servicio</option>';
        }
    });

    btnAnadirServicio.addEventListener('click', function() {
        const servicioOption = selectServicio.options[selectServicio.selectedIndex];
        const empleadoOption = selectEmpleadoServicio.options[selectEmpleadoServicio.selectedIndex];

        if (!servicioOption.value || !empleadoOption.value) {
            alert('Debe seleccionar un servicio y un empleado especialista.');
            return;
        }

        const idServicio = servicioOption.value;
        if (document.querySelector(`tr[data-id-servicio='${idServicio}']`)) {
            alert('Este servicio ya ha sido añadido.');
            return;
        }

        const nombreServicio = servicioOption.dataset.nombre;
        const precio = servicioOption.dataset.precio;
        const idEmpleado = empleadoOption.value;
        const nombreEmpleado = empleadoOption.textContent;

        const newRow = document.createElement('tr');
        newRow.dataset.precio = precio;
        newRow.dataset.idServicio = idServicio;
        newRow.innerHTML = `
            <td>
                ${nombreServicio}
                <input type="hidden" name="servicios[${idServicio}][precio]" value="${precio}">
            </td>
            <td>
                ${nombreEmpleado}
                <input type="hidden" name="servicios[${idServicio}][empleado]" value="${idEmpleado}">
            </td>
            <td>$${parseFloat(precio).toFixed(2)}</td>
            <td><button type="button" class="btn btn-danger btn-sm btn-quitar-servicio">Quitar</button></td>
        `;
        tablaServiciosVenta.appendChild(newRow);
        
        recalcularTodo();
        selectServicio.value = '';
        selectEmpleadoServicio.innerHTML = '<option value="">Primero elija un servicio</option>';
        selectEmpleadoServicio.disabled = true;
    });

    tablaServiciosVenta.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('btn-quitar-servicio')) {
            e.target.closest('tr').remove();
            recalcularTodo();
        }
    });

    descuentoInput.addEventListener('input', recalcularTodo);
});
</script>