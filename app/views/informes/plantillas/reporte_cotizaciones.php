<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Cotizaciones</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; }
        h1, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        thead { background-color: #f2f2f2; }
        tfoot { font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>Reporte de Cotizaciones</h1>
    <p>Desde el <?= htmlspecialchars($fechaInicio) ?> hasta el <?= htmlspecialchars($fechaFin) ?></p>
    <hr>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Estado</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $totalGeneral = 0;
            foreach ($cotizaciones as $cotizacion): 
                $totalGeneral += $cotizacion['total'];
            ?>
            <tr>
                <td>#<?= htmlspecialchars($cotizacion['id_cotizacion']) ?></td>
                <td><?= htmlspecialchars(date('d/m/Y', strtotime($cotizacion['fecha_creacion']))) ?></td>
                <td><?= htmlspecialchars($cotizacion['cliente']) ?></td>
                <td><?= htmlspecialchars($cotizacion['estado']) ?></td>
                <td class="text-right">$<?= number_format($cotizacion['total'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>Total General Cotizado:</strong></td>
                <td class="text-right"><strong>$<?= number_format($totalGeneral, 2) ?></strong></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>