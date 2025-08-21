<?php
require_once('../../includes/db.php');
include_once('../../includes/navbar.php');


// Obtener estados desde la base de datos
$stmt_estados = $pdo->query("SELECT id_estado, descripcion_estado FROM estado_obj");
$estados = $stmt_estados->fetchAll(PDO::FETCH_ASSOC);

// Si el formulario se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre_elemento']; // coincide con name="nombre_elemento"
    $descripcion = isset($_POST['descript_elem']) ? $_POST['descript_elem'] : '';
    $stock = $_POST['stock_elem'];
    $precio = $_POST['valor_unid'];
    $tipo_prod = $_POST['tipo_prod'];
    $presenta_pro = $_POST['presenta_pro'];
    $estado = $_POST['estad_pro'];

    // Validamos los campos
    if (empty($nombre) || empty($stock) || empty($precio)) {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        // Insertamos el nuevo producto
        $sql = "INSERT INTO maestro_ele (nombre_elem, descript_elem, stock_elem, valor_unid, tipo_prod, presenta_pro, estad_pro)
        VALUES (:nombre_elem, :descript_elem, :stock_elem, :valor_unid, :tipo_prod, :presenta_pro, :estad_pro)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
        'nombre_elem' => $nombre,
        'descript_elem' => $descripcion,
        'stock_elem' => $stock,
        'valor_unid' => $precio,
        'tipo_prod' => $tipo_prod,
        'presenta_pro' => $presenta_pro,
        'estad_pro' => $estado,
]);


        // Redirigimos después de agregar
        header('Location: index_productos.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container py-4">
    <h2>Agregar Producto</h2>

    <a href="index_productos.php" class="btn btn-secondary mb-3">← Volver a la Lista de Productos</a>

    <!-- Mostrar mensaje de error o éxito -->
    <?php if (isset($mensaje)): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <form action="crear.php" method="POST">
        <div class="mb-3">
            <label for="nombre_elemento" class="form-label">Nombre del Producto</label>
            <input type="text" class="form-control" id="nombre_elemento" name="nombre_elemento" required>
        </div>

        <div class="mb-3">
            <label for="descript_elem" class="form-label">Descripción</label>
            <textarea class="form-control" id="descript_elem" name="descript_elem" required></textarea>
        </div>

        <div class="mb-3">
            <label for="stock_elem" class="form-label">Stock</label>
            <input type="number" class="form-control" id="stock_elem" name="stock_elem" required>
        </div>

        <div class="mb-3">
            <label for="valor_unid" class="form-label">Precio Unitario</label>
            <input type="number" class="form-control" id="valor_unid" name="valor_unid" required>
        </div>

        <div class="mb-3">
            <label for="tipo_prod" class="form-label">Tipo de Producto</label>
            <input type="text" class="form-control" id="tipo_prod" name="tipo_prod" required>
        </div>

        <div class="mb-3">
            <label for="presenta_pro" class="form-label">Presentación</label>
            <input type="text" class="form-control" id="presenta_pro" name="presenta_pro" required>
        </div>

        <div class="mb-3">
            <label for="estad_pro" class="form-label">Estado</label>
            <select class="form-control" id="estad_pro" name="estad_pro" required>
                <?php foreach ($estados as $estado): ?>
                    <option value="<?php echo htmlspecialchars($estado['id_estado']); ?>">
                        <?php echo htmlspecialchars($estado['descripcion_estado']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- ✅ Botón de Guardar -->
        <button type="submit" class="btn btn-success">Guardar Producto</button>
        <a href="index_productos.php" class="btn btn-secondary">Cancelar</a>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



