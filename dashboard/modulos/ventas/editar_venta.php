<?php
require_once(__DIR__ . '/../../../conexion.php');
$pdo = Conexion::Conectar();

if (isset($_GET['id'])) {
    $id_venta = $_GET['id'];

    $consulta = "
    SELECT 
        v.id_venta,
        t.nombre_venta AS tipo_venta,
        c.nombre_cliente,
        e.nombre_empleado,
        m.nombre_servicio AS nombre_producto,
        d.cantidad,
        d.precio_unitario
    FROM ventas v
    JOIN detalle_factura d ON v.id_venta = d.id_venta
    JOIN clientes c ON v.id_cliente = c.id_cliente
    JOIN empleados e ON v.id_empleado = e.id_empleado
    JOIN maestro_servicios m ON d.id_servicio = m.id_servicio
    JOIN tipo_venta t ON v.id_tipo_venta = t.id_tipo_venta
    WHERE v.id_venta = :id_venta
    LIMIT 1
";
    $stmt = $pdo->prepare($consulta);
    $stmt->execute([':id_venta' => $id_venta]);
    $venta = $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$venta) {
        die("La venta no fue encontrada.");
    }
} else {
    die("ID de venta no proporcionado.");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

    <div class="container mt-5">
        <h2 class="mb-4">Editar Venta</h2>

        <form action="procesar_venta.php" method="POST" class="border p-4 rounded bg-light text-dark">
            <input type="hidden" name="id_venta" value="<?php echo htmlspecialchars($venta['id_venta']); ?>">

            <div class="mb-3">
                <label for="tipo_venta" class="form-label">Tipo de Venta</label>
                <input type="text" name="tipo_venta" class="form-control"
                    value="<?php echo htmlspecialchars($venta['tipo_venta']); ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Cliente</label>
                <input type="text" class="form-control"
                    value="<?php echo htmlspecialchars($venta['nombre_cliente']); ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Empleado</label>
                <input type="text" class="form-control"
                    value="<?php echo htmlspecialchars($venta['nombre_empleado']); ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Producto</label>
                <input type="text" class="form-control"
                    value="<?php echo htmlspecialchars($venta['nombre_producto']); ?>" disabled>
            </div>

            <div class="mb-3">
                <label for="cantidad_elem" class="form-label">Cantidad</label>
                <input type="number" name="cantidad_elem" class="form-control"
                    value="<?php echo htmlspecialchars($venta['cantidad_elem']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="valor_elem" class="form-label">Precio Unitario</label>
                <input type="number" step="0.01" name="valor_elem" class="form-control"
                    value="<?php echo htmlspecialchars($venta['valor_elem']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar Venta</button>
            <a href="../../index.php?modulo=ventas" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

</body>

</html>