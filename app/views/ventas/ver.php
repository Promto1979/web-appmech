<h1 class="mt-4">Detalle de Venta #<?= htmlspecialchars($venta['id_venta']) ?></h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>ventas">Ventas</a></li>
    <li class="breadcrumb-item active">Detalle</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-file-invoice me-1"></i>
        Información de la Venta
        <a href="<?= BASE_URL ?>ventas/pdf/<?= $venta['id_venta'] ?>" class="btn btn-danger btn-sm float-end" target="_blank">
            <i class="fas fa-file-pdf me-1"></i> Generar PDF
        </a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h5>Cliente:</h5>
                <p><?= htmlspecialchars($venta['cliente_nombre_completo'] ?? 'N/A') ?></p>
            </div>
            <div class="col-md-6">
                <h5>Atendido por:</h5>
                <p><?= htmlspecialchars($venta['empleado_nombre_completo'] ?? 'N/A') ?></p>
            </div>
            <div class="col-md-6">
                <h5>Fecha y Hora:</h5>
                <p><?= htmlspecialchars(date('d/m/Y h:i A', strtotime($venta['fecha_venta']))) ?></p>
            </div>
            <div class="col-md-6">
                <h5>Estado:</h5>
                <p><?= htmlspecialchars($venta['estado'] ?? 'No definido') ?></p>
            </div>
        </div>

        <h5>Servicios Realizados</h5>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Servicio</th>
                    <th class="text-end">Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($servicios as $servicio): ?>
                <tr>
                    <td><?= htmlspecialchars($servicio['nombre_servicio']) ?></td>
                    <td class="text-end">$<?= number_format($servicio['precio_unitario'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="fw-bold">
                <tr>
                    <td class="text-end">Subtotal:</td>
                    <td class="text-end">$<?= number_format($venta['subtotal'], 2) ?></td>
                </tr>
                <tr>
                    <td class="text-end">Impuestos:</td>
                    <td class="text-end">$<?= number_format($venta['impuestos'], 2) ?></td>
                </tr>
                <tr>
                    <td class="text-end">Descuento:</td>
                    <td class="text-end">-$<?= number_format($venta['descuento'], 2) ?></td>
                </tr>
                <tr class="table-group-divider">
                    <td class="text-end fs-5">Total Factura:</td>
                    <td class="text-end fs-5">$<?= number_format($venta['total'], 2) ?></td>
                </tr>
                <tr>
                    <td class="text-end text-danger">Saldo Pendiente:</td>
                    <td class="text-end text-danger">$<?= number_format($venta['saldo_pendiente'], 2) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-history me-1"></i> Historial de Pagos</div>
            <div class="card-body">
                <table class="table">
                    <thead><tr><th>Fecha</th><th>Monto</th><th>Método</th><th>Observaciones</th></tr></thead>
                    <tbody>
                        <?php if (empty($pagos)): ?>
                            <tr><td colspan="4" class="text-center">No hay pagos registrados.</td></tr>
                        <?php else: ?>
                            <?php foreach($pagos as $pago): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($pago['fecha_pago'])) ?></td>
                                <td>$<?= number_format($pago['monto_pagado'], 2) ?></td>
                                <td><?= htmlspecialchars($pago['metodo_pago']) ?></td>
                                <td><?= htmlspecialchars($pago['observaciones']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-dollar-sign me-1"></i> Registrar Nuevo Pago</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>ventas/registrar-pago" method="POST">
                    <input type="hidden" name="id_venta" value="<?= $venta['id_venta'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Monto a Pagar</label>
                        <input type="number" step="0.01" name="monto_pagado" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Método de Pago</label>
                        <select name="metodo_pago" class="form-select">
                            <option>Efectivo</option><option>Tarjeta</option><option>Transferencia</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha del Pago</label>
                        <input type="date" name="fecha_pago" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Registrar Pago</button>
                </form>
            </div>
        </div>
    </div>
</div>