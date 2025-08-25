<?php
// Conexión a la base de datos
include('../../includes/db.php');
include_once('../../includes/navbar.php');

// Verificar si se recibe un ID de servicio
if (isset($_GET['id'])) {
    $id_servicio = $_GET['id'];

    // Consulta para obtener datos del servicio
    $consulta = "
        SELECT 
            ms.id_servicio,
            ms.nombre_servicio,
            ms.descripcion,
            ms.precio,
            ms.estado,
            ts.id_tipo_servicio,
            ts.nombre_servicio AS tipo_nombre
        FROM maestro_servicios ms
        JOIN tipo_servicio ts ON ms.id_tipo_servicio = ts.id_tipo_servicio
        WHERE ms.id_servicio = :id_servicio
    ";
    $stmt = $pdo->prepare($consulta);
    $stmt->execute([':id_servicio' => $id_servicio]);
    $servicio = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$servicio) {
        die("Servicio no encontrado.");
    }
} else {
    die("ID de servicio no proporcionado.");
}

// Consultar todos los tipos de servicio para el <select>
$tipos = $pdo->query("SELECT id_tipo_servicio, nombre_servicio FROM tipo_servicio")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Servicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    <h2 class="mb-4">Editar Servicio</h2>

    <form action="procesar_servicio.php" method="POST" class="border p-4 rounded bg-light text-dark">
        <input type="hidden" name="id_servicio" value="<?php echo htmlspecialchars($servicio['id_servicio']); ?>">

        <div class="mb-3">
            <label for="nombre_servicio" class="form-label">Nombre del Servicio</label>
            <input type="text" name="nombre_servicio" class="form-control" 
                   value="<?php echo htmlspecialchars($servicio['nombre_servicio']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" required><?php echo htmlspecialchars($servicio['descripcion']); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" 
                   value="<?php echo htmlspecialchars($servicio['precio']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="id_tipo_servicio" class="form-label">Tipo de Servicio</label>
            <select name="id_tipo_servicio" class="form-select" required>
                <option value="">Seleccione tipo</option>
                <?php foreach ($tipos as $tipo): ?>
                    <option value="<?php echo $tipo['id_tipo_servicio']; ?>" 
                        <?php echo ($tipo['id_tipo_servicio'] == $servicio['id_tipo_servicio']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($tipo['nombre_servicio']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
                <option value="activo" <?php echo ($servicio['estado'] == 'activo') ? 'selected' : ''; ?>>Activo</option>
                <option value="inactivo" <?php echo ($servicio['estado'] == 'inactivo') ? 'selected' : ''; ?>>Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
        <a href="index_servicios.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

</body>
</html>