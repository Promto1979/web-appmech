<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura de Venta #<?= htmlspecialchars($venta['id_venta']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { max-width: 150px; height: auto; float: left; margin-right: 20px; }
        .header h1 { margin: 0; font-size: 24px; color: #333; float: left; }
        .header p { margin: 0; font-size: 10px; text-align: left; }
        .company-info { text-align: left; float: left; width: 60%; }
        .invoice-details { text-align: right; float: right; width: 35%; }
        .clearfix::after { content: ""; clear: both; display: table; }

        .section-title { background-color: #f2f2f2; padding: 5px; margin-top: 20px; margin-bottom: 10px; border-left: 5px solid #007bff; }
        .client-info, .employee-info { width: 48%; float: left; margin-bottom: 15px; }
        .client-info { margin-right: 4%; } /* Espacio entre las columnas */

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }

        .totals { width: 30%; float: right; margin-top: 20px; }
        .totals td { padding: 5px; }
        .footer { text-align: center; margin-top: 50px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header clearfix">
        <img src="<?= BASE_URL ?>public/assets/images/logo_mechanix.png" alt="Logo de la Empresa">
        <div class="company-info">
            <h1>Mechanix Auto</h1>
            <p>Razón Social: Mechanix Auto S.A.S.</p>
            <p>NIT: 900.123.456-7</p>
            <p>Dirección: Calle 123 # 45 - 67, Bogotá D.C., Colombia</p>
            <p>Teléfono: +57 310 123 4567</p>
            <p>Correo: info@mechanix-auto.me</p>
        </div>
        <div class="invoice-details">
            <p><strong>FACTURA DE VENTA #<?= htmlspecialchars($venta['id_venta']) ?></strong></p>
            <p>Fecha de Emisión: <?= date('d/m/Y H:i', strtotime($venta['fecha_venta'])) ?></p>
            <p>Tipo de Pago: <?= htmlspecialchars($venta['tipo_pago_nombre']) ?></p>
            <p>Estado: <?= htmlspecialchars($venta['estado']) ?></p>
        </div>
    </div>
    <hr style="clear: both; margin-top: 30px; margin-bottom: 30px;">

    <div class="section-title">Información del Cliente</div>
    <div class="client-info">
        <p><strong>Cliente:</strong> <?= htmlspecialchars($venta['cliente_nombre'] . ' ' . $venta['cliente_apellido']) ?></p>
        <p><strong>Documento:</strong> <?= htmlspecialchars($venta['cliente_documento']) ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($venta['cliente_telefono']) ?></p>
        <p><strong>Correo:</strong> <?= htmlspecialchars($venta['cliente_correo']) ?></p>
        <p><strong>Dirección:</strong> <?= htmlspecialchars($venta['cliente_direccion']) ?></p>
    </div>
    
    <div class="section-title" style="clear: both;">Detalles de la Venta</div>
    <table>
        <thead>
            <tr>
                <th>Servicio</th>
                <th class="text-right">Precio Unitario</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detallesVenta as $detalle): ?>
                <tr>
                    <td><?= htmlspecialchars($detalle['nombre_servicio']) ?></td>
                    <td class="text-right">$<?= number_format($detalle['precio_servicio'], 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals clearfix">
        <table>
            <tr>
                <td>Subtotal (sin IVA):</td>
                <td class="text-right">$<?= number_format($venta['subtotal'], 2, ',', '.') ?></td>
            </tr>
            <tr>
                <td>IVA (19%):</td>
                <td class="text-right">$<?= number_format($venta['impuestos'], 2, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Descuento:</td>
                <td class="text-right">$<?= number_format($venta['descuento'], 2, ',', '.') ?></td>
            </tr>
            <tr>
                <td><strong>TOTAL A PAGAR:</strong></td>
                <td class="text-right"><strong>$<?= number_format($venta['total'], 2, ',', '.') ?></strong></td>
            </tr>
        </table>
    </div>

    <div class="footer" style="clear: both;">
        <p>Gracias por su preferencia.</p>
        <p>Mechanix Auto - NIT 900.123.456-7</p>
    </div>
</body>
</html>