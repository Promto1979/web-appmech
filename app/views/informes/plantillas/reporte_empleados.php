<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Empleados</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; }
        h1 { text-align: center; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        thead { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Listado de Empleados Activos</h1>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo Electrónico</th>
                <th>Teléfono</th>
                <th>Cargo</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($empleados)): ?>
                <tr><td colspan="5" style="text-align: center;">No hay empleados activos para mostrar.</td></tr>
            <?php else: ?>
                <?php foreach ($empleados as $empleado): ?>
                <tr>
                    <td><?= htmlspecialchars($empleado['nombre_empleado']) ?></td>
                    <td><?= htmlspecialchars($empleado['apellido_empleado']) ?></td>
                    <td><?= htmlspecialchars($empleado['correo']) ?></td>
                    <td><?= htmlspecialchars($empleado['telefono'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($empleado['cargo'] ?? 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>