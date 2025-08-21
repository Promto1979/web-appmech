<?php
// Conexión a la base de datos
require_once('../../includes/db.php');
include_once('../../includes/navbar.php');

if (!isset($_GET['id'])) {
    die("Error: ID de producto no proporcionado.");
}



// Obtener el ID del producto
$cod_elemento = isset($_GET['id']) ? $_GET['id'] : null;


// Si no hay ID, redirigir al listado
if (!$cod_elemento) {
    header('Location: index_productos.php');
    exit;
}

// Consultar el producto a editar
$sql = "SELECT * FROM maestro_ele WHERE cod_elemento = :cod_elemento";
$stmt = $pdo->prepare($sql);
$stmt->execute(['cod_elemento' => $cod_elemento]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no existe el producto, redirigir
if (!$producto) {
    header('Location: index_productos.php');
    exit;
}

// Si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_ele = $_POST['nombre_elem'];
    $descript_elem = $_POST['descript_elem'];
    $stock_elem = $_POST['stock_elem'];
    $valor_unid = $_POST['valor_unid'];
    $tipo_prod = $_POST['tipo_prod'];
    $presenta_pro = $_POST['presenta_pro'];
    $estad_pro = $_POST['estad_pro'];

    // Actualizar el producto
    $sql = "UPDATE maestro_ele SET 
                nombre_elem = :nombre_elem,
                descript_elem = :descript_elem,
                stock_elem = :stock_elem,
                valor_unid = :valor_unid,
                tipo_prod = :tipo_prod,
                presenta_pro = :presenta_pro,
                estad_pro = :estad_pro
            WHERE cod_elemento = :cod_elemento";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre_elem' => $nombre_elem,
        ':descript_elem' => $descript_elem,
        ':stock_elem' => $stock_elem,
        ':valor_unid' => $valor_unid,
        ':tipo_prod' => $tipo_prod,
        ':presenta_pro' => $presenta_pro,
        ':estad_pro' => $estad_pro,
        ':cod_elemento' => $cod_elemento
    ]);

    header('Location: index_productos.php');
    exit;
}

// Obtener los estados disponibles
$estados = $pdo->query("SELECT id_estado, descripcion_estado FROM estado_obj")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <!-- Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    
<div class="container mt-5">
    <h2 class="mb-4">Editar Producto</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre del Elemento:</label>
            <input type="text" name="nombre_elem" class="form-control" value="<?php echo htmlspecialchars($producto['nombre_elem']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción:</label>
            <input type="text" name="descript_elem" class="form-control" value="<?php echo htmlspecialchars($producto['descript_elem']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock:</label>
            <input type="number" name="stock_elem" class="form-control" value="<?php echo htmlspecialchars($producto['stock_elem']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Valor Unitario:</label>
            <input type="number" step="0.01" name="valor_unid" class="form-control" value="<?php echo htmlspecialchars($producto['valor_unid']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipo de Producto:</label>
            <input type="text" name="tipo_prod" class="form-control" value="<?php echo htmlspecialchars($producto['tipo_prod']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Presentación:</label>
            <input type="text" name="presenta_pro" class="form-control" value="<?php echo htmlspecialchars($producto['presenta_pro']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Estado:</label>
            <select name="estad_pro" class="form-select" required>
                <option value="">Seleccione un Estado</option>
                <?php foreach ($estados as $estado): ?>
                    <option value="<?php echo $estado['id_estado']; ?>" <?php echo ($estado['id_estado'] == $producto['estad_pro']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($estado['descripcion_estado']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="index_productos.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<!-- Bootstrap JS Bundle desde CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


