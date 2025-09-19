<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Productividad</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; }
        h1, p { text-align: center; }
        h3 { margin-top: 25px; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        thead tr { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Reporte de Productividad por Empleado</h1>
    <p>Desde el <?= htmlspecialchars($fechaInicio) ?> hasta el <?= htmlspecialchars($fechaFin) ?></p>
    
    <?php 
    $empleadoActual = null;
    if (empty($datos)): ?>
        <p>No se encontraron registros para este rango de fechas.</p>
    <?php else:
        foreach ($datos as $registro):
            // Si el empleado es diferente al anterior, creamos un nuevo encabezado y tabla
            if ($registro['empleado'] !== $empleadoActual):
                if ($empleadoActual !== null):
                    echo '</tbody></table>'; // Cierra la tabla anterior
                endif;
                
                $empleadoActual = $registro['empleado'];
    ?>
    <h3><?= htmlspecialchars($empleadoActual) ?></h3>
    <table>
        <thead>
            <tr>
                <th width="30%">Fecha de Realización</th>
                <th>Servicio Realizado</th>
            </tr>
        </thead>
        <tbody>
    <?php 
            endif; 
    ?>
            <tr>
                <td><?= htmlspecialchars(date('d/m/Y', strtotime($registro['fecha_realizacion']))) ?></td>
                <td><?= htmlspecialchars($registro['servicio']) ?></td>
            </tr>
    <?php 
        endforeach; 
        if ($empleadoActual !== null):
            echo '</tbody></table>'; // Cierra la última tabla
        endif;
    endif;
    ?>
</body>
</html>