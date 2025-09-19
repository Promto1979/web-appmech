<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #<?= htmlspecialchars($venta['id_venta']) ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap');
        @page { margin: 1.5cm 1.5cm 1.5cm 1.5cm; }
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; }
        .header-table { width: 100%; border-bottom: 3px solid #007bff; padding-bottom: 15px; margin-bottom: 30px; }
        .header-table td { vertical-align: middle; }
        .logo { max-width: 180px; }
        .company-details { text-align: right; }
        .company-details h2 { margin: 0; font-size: 24px; color: #007bff; font-family: 'Poppins', sans-serif; }
        .info-section { width: 100%; margin-bottom: 25px; }
        .info-section td { width: 50%; vertical-align: top; }
        .info-section h3 { margin-top: 0; font-size: 14px; text-transform: uppercase; color: #555; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .info-section p { line-height: 1.4; margin: 0; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 8px; vertical-align: top; }
        .items-table thead th { background: #007bff; color: #fff; text-align: left; text-transform: uppercase; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals-section { margin-top: 20px; width: 50%; margin-left: 50%; }
        .totals-table { width: 100%; }
        .totals-table td { padding: 5px 8px; }
        .totals-table .total-row td { font-weight: bold; font-size: 1.2em; background-color: #f2f2f2; border-top: 2px solid #333; }
        #footer {position: fixed; left: 0; right: 0; bottom: 0; padding: 0.5cm 1.8cm; text-align: center; font-size: 8px; color: #555; border-top: 0.5px solid #ccc; background: #fff;}
        #footer .thanks { margin-top: 10px; font-size: 10px; font-style: italic; font-weight: bold; text-align: center; color: #007bff;}
    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="header-table">
            <tr>
                <td>
                    <img src="data:image/png;base64,<?= base64_encode(file_get_contents(BASE_PATH . '/public_html/public/assets/images/logo.PNG')) ?>" alt="Logo" class="logo">
                </td>
                <td class="company-details">
                    <h2><?= htmlspecialchars($_ENV['COMPANY_NAME'] ?? 'Mechanix Taller') ?></h2>
                    <p><?= htmlspecialchars($_ENV['COMPANY_NIT'] ?? 'NIT: 000.000.000-0') ?></p>
                    <p><?= htmlspecialchars($_ENV['COMPANY_ADDRESS'] ?? 'Dirección de la Empresa') ?></p>
                    <p><?= htmlspecialchars($_ENV['COMPANY_PHONE'] ?? 'Teléfono de la Empresa') ?></p>
                    <p><?= htmlspecialchars($_ENV['COMPANY_EMAIL'] ?? 'info@mechanix-auto.me') ?></p>
                </td>
            </tr>
        </table>

        <table class="info-section">
            <tr>
                <td>
                    <h3>Facturar a:</h3>
                    <p>
                        <strong><?= htmlspecialchars($venta['cliente_nombre_completo']) ?></strong><br>
                        Doc: <?= htmlspecialchars($venta['cliente_documento'] ?? 'N/A') ?><br>
                        Dirección: <?= htmlspecialchars($venta['cliente_direccion'] ?? 'N/A') ?><br>
                        Teléfono: <?= htmlspecialchars($venta['cliente_telefono'] ?? 'N/A') ?><br>
                        Correo: <?= htmlspecialchars($venta['cliente_correo'] ?? 'N/A') ?>
                    </p>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <h3 style="font-size: 20px; margin:0;">FACTURA</h3>
                    <p>
                        <strong>N°:</strong> <?= htmlspecialchars($venta['id_venta']) ?><br>
                        <strong>Fecha:</strong> <?= htmlspecialchars(date('d/m/Y h:i A', strtotime($venta['fecha_venta']))) ?><br>
                        <strong>Atendido por:</strong> <?= htmlspecialchars($venta['empleado_nombre_completo']) ?><br>
                        <strong>Estado:</strong> <?= htmlspecialchars($venta['estado'] ?? 'No definido') ?><br>
                        <strong>Forma de Pago:</strong> <?= htmlspecialchars($venta['tipo_pago'] ?? 'No definida') ?>
                    </p>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width:10%;" class="text-center">Cant.</th>
                    <th style="width:60%;">Servicio / Concepto</th>
                    <th class="text-right">Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($servicios as $servicio): ?>
                <tr>
                    <td class="text-center">1.00</td>
                    <td>
                        <strong><?= htmlspecialchars($servicio['nombre_servicio']) ?></strong><br>
                        <small style="color: #555;"><?= htmlspecialchars($servicio['descripcion'] ?? '') ?></small>
                    </td>
                    <td class="text-right">$<?= number_format($servicio['precio_unitario'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals-section">
            <table class="totals-table">
                <tbody>
                    <tr>
                        <td>Subtotal:</td>
                        <td class="text-right">$<?= number_format($venta['subtotal'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Impuestos:</td>
                        <td class="text-right">$<?= number_format($venta['impuestos'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Descuento:</td>
                        <td class="text-right">-$<?= number_format($venta['descuento'], 2) ?></td>
                    </tr>
                    <tr class="total-row">
                        <td>TOTAL:</td>
                        <td class="text-right">$<?= number_format($venta['total'], 2) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div id="footer">
            <p><strong>Términos de Garantía:</strong> Repuestos por 3 meses, mano de obra por 1 mes. 
                La garantía no cubre daños por mal uso o negligencia.</p>
            <p><strong>Habeas Data:</strong> En cumplimiento de la Ley 1581 de 2012, 
                le informamos que sus datos serán tratados para gestionar la presente relación comercial.</p>
            <p class="thanks">¡Gracias por elegir nuestros servicios!</p>
        </div>
    </div>
</body>
</html>