<?php
// Incluir la conexión a la base de datos
include('../../includes/db.php');
include_once('../../includes/navbar.php');


// Consultar tipos de venta (opcional para filtros)
$consulta_tipo_venta = "SELECT * FROM tipo_venta";
$resultado_tipo_venta = $pdo->query($consulta_tipo_venta);

// Si se han enviado los parámetros del formulario de fechas
$fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : '';
$fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : '';

// Consulta para obtener ventas dentro del rango de fechas
$sql = "SELECT v.nro_factura, v.fecha_venta, c.nombre_cliente, e.nombre_empleado, t.tipo_venta_nombre, SUM(d.valor_total) AS total_venta
        FROM ventas v
        JOIN clientes c ON v.id_cliente = c.id_cliente
        JOIN empleado e ON v.id_empleado = e.id_empleado
        JOIN tipo_venta t ON v.tipo_venta = t.tipo_venta
        JOIN detalle_fact d ON v.nro_factura = d.nro_factura
        WHERE v.fecha_venta BETWEEN :fecha_inicio AND :fecha_fin
        GROUP BY v.nro_factura
        ORDER BY v.fecha_venta DESC";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':fecha_inicio', $fecha_inicio);
$stmt->bindParam(':fecha_fin', $fecha_fin);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ventas</title>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap para mejorar la interfaz -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

    <div class="container mt-4">
        <h2 class="text-center">Reporte de Ventas</h2>
        <a href="../../public/index.php" class="btn btn-secondary mb-3">Volver al Inicio</a>

        <!-- Formulario de filtro de fechas -->
        <form action="reportes.php" method="POST">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="<?php echo $fecha_inicio; ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="fecha_fin" class="form-label">Fecha de Fin</label>
                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="<?php echo $fecha_fin; ?>" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Generar Reporte</button>
                </div>
            </div>
        </form>

        <!-- Si las fechas están definidas, mostrar la tabla de resultados -->
        <?php if ($fecha_inicio && $fecha_fin): ?>
            <h3 class="text-center mt-4">Ventas entre <?php echo $fecha_inicio; ?> y <?php echo $fecha_fin; ?></h3>

            <!-- Tabla con los reportes de ventas -->
            <table class="table table-striped mt-4">
                <thead>
                    <tr>
                        <th>Nro. Factura</th>
                        <th>Fecha de Venta</th>
                        <th>Cliente</th>
                        <th>Empleado</th>
                        <th>Tipo de Venta</th>
                        <th>Total Venta</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($venta = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo $venta['nro_factura']; ?></td>
                            <td><?php echo $venta['fecha_venta']; ?></td>
                            <td><?php echo $venta['nombre_cliente']; ?></td>
                            <td><?php echo $venta['nombre_empleado']; ?></td>
                            <td><?php echo $venta['tipo_venta_nombre']; ?></td>
                            <td><?php echo number_format($venta['total_venta'], 2, ',', '.'); ?> €</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <a href="exportar_excel.php" class="btn btn-success mb-3">📄 Exportar a Excel</a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

