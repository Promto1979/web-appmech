<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        p { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        thead { background-color: #f2f2f2; }
        tfoot { font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>Reporte de Ventas</h1>
    <p>Desde el <?= htmlspecialchars($fechaInicio) ?> hasta el <?= htmlspecialchars($fechaFin) ?></p>
    
    <table>
        <thead>
            <tr>
                <th>N° Factura</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Estado</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $totalGeneral = 0;
            foreach ($ventas as $venta): 
                $totalGeneral += $venta['total'];
            ?>
            <tr>
                <td>#<?= htmlspecialchars($venta['id_venta']) ?></td>
                <td><?= htmlspecialchars(date('d/m/Y', strtotime($venta['fecha_venta']))) ?></td>
                <td><?= htmlspecialchars($venta['cliente']) ?></td>
                <td><?= htmlspecialchars($venta['estado'] ?? 'N/A') ?></td>
                <td class="text-right">$<?= number_format($venta['total'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>Total General:</strong></td>
                <td class="text-right"><strong>$<?= number_format($totalGeneral, 2) ?></strong></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>