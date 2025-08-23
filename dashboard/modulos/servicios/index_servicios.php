<?php
// Incluir la conexión a la base de datos
include('../../includes/db.php');
include_once('../../includes/navbar.php');

// Consultar todas las ventas
$consulta = "SELECT * FROM ventas v
             JOIN clientes c ON v.id_cliente = c.id_cliente
             JOIN empleado e ON v.id_empleado = e.id_empleado
             JOIN tipo_venta t ON v.tipo_venta = t.tipo_venta";
$resultado = $pdo->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Ventas</title>
    <!-- Incluir Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Listado de Ventas</h2>

    <!-- Enlace para crear una nueva venta -->
    <a href="crear_ventas.php" class="btn btn-success mb-3">Crear Venta</a>

    <!-- Botón para volver a la página principal -->
    <a href="../../public/index.php" class="btn btn-secondary mb-3">Volver al Panel</a>

    <table class="table table-dark table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nro. Factura</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Empleado</th>
                <th>Tipo de Venta</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($venta = $resultado->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($venta['nro_factura']); ?></td>
                    <td><?php echo htmlspecialchars($venta['fecha_venta']); ?></td>
                    <td><?php echo htmlspecialchars($venta['nombre_cliente']); ?></td>
                    <td><?php echo htmlspecialchars($venta['nombre_empleado']); ?></td>
                    <td><?php echo htmlspecialchars($venta['tipo_venta_nombre']); ?></td>
                    <td>
                        <a href="editar_venta.php?id=<?php echo $venta['nro_factura']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar_venta.php?id=<?php echo $venta['nro_factura']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar esta venta?')">Eliminar</a>
                        <a href="../../public/factura_pdf.php?nro_factura=<?php echo $venta['nro_factura']; ?>"target="_blank" class="btn btn-info btn-sm">PDF</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <hr>
    <form action="factura_pdf.php" method="get" class="mt-4">
        <div class="input-group">
            <input type="text" name="nro_factura" class="form-control" placeholder="Ingrese el número de factura" required>
            <button type="submit" class="btn btn-primary">Generar Factura PDF</button>
        </div>
    </form>
</div>

<!-- Incluir Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


