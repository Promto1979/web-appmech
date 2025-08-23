<?php
// Conexión a la base de datos
include('../../includes/db.php');
include_once('../../includes/navbar.php');

// Verificar si se recibe un ID de venta
if (isset($_GET['id'])) {
    $id_venta = $_GET['id'];

    // Consulta para obtener todos los datos de la venta incluyendo nombres
    $consulta = "
        SELECT 
            v.nro_factura,
            v.tipo_venta,
            c.nombre_cliente,
            e.nombre_empleado,
            m.nombre_elem,
            d.cantidad_elem,
            d.valor_elem
        FROM ventas v
        JOIN detalle_fact d ON v.nro_factura = d.nro_factura
        JOIN clientes c ON v.id_cliente = c.id_cliente
        JOIN empleado e ON v.id_empleado = e.id_empleado
        JOIN maestro_ele m ON d.cod_elemento = m.cod_elemento
        WHERE v.nro_factura = :nro_factura
    ";
    $stmt = $pdo->prepare($consulta);
    $stmt->execute([':nro_factura' => $id_venta]);
    $venta = $stmt->fetch(PDO::FETCH_ASSOC);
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

    <h2 class="mb-4">Editar Venta</h2>

    <form action="procesar_venta.php" method="POST" class="border p-4 rounded bg-light">
        <input type="hidden" name="nro_factura" value="<?php echo htmlspecialchars($venta['nro_factura']); ?>">

        <div class="mb-3">
            <label for="tipo_venta" class="form-label">Tipo de Venta</label>
            <input type="text" name="tipo_venta" class="form-control" value="<?php echo htmlspecialchars($venta['tipo_venta']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($venta['nombre_cliente']); ?>" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Empleado</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($venta['nombre_empleado']); ?>" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Producto</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($venta['nombre_elem']); ?>" disabled>
        </div>

        <div class="mb-3">
            <label for="cantidad_elem" class="form-label">Cantidad</label>
            <input type="number" name="cantidad_elem" class="form-control" value="<?php echo htmlspecialchars($venta['cantidad_elem']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="valor_elem" class="form-label">Precio Unitario</label>
            <input type="number" step="0.01" name="valor_elem" class="form-control" value="<?php echo htmlspecialchars($venta['valor_elem']); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Venta</button>
    </form>

</body>
</html>




