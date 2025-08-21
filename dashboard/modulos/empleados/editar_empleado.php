<?php
require_once('../../includes/db.php');
include_once('../../includes/navbar.php');


// Si se recibe un id por GET, cargamos el empleado correspondiente
if (isset($_GET['id'])) {
    $id_empleado = $_GET['id'];

    // Consultamos los datos del empleado
    $sql = "SELECT * FROM empleado WHERE id_empleado = :id_empleado";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_empleado' => $id_empleado]);
    $empleado = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$empleado) {
        die("Empleado no encontrado.");
    }
}

// Si se recibe el formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre_empleado'];
    $cargo = $_POST['cargo_empleado'];
    $telefono = $_POST['telefono_empleado'];

    // Validamos los campos
    if (empty($nombre) || empty($cargo) || empty($telefono)) {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        // Actualizamos los datos del empleado
        $sql = "UPDATE empleado SET nombre_empleado = :nombre_empleado, cargo_empleado = :cargo_empleado, telefono_empleado = :telefono_empleado WHERE id_empleado = :id_empleado";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre_empleado' => $nombre,
            ':cargo_empleado' => $cargo,
            ':telefono_empleado' => $telefono,
            ':id_empleado' => $id_empleado
        ]);

        // Redirigimos después de actualizar
        header('Location: index_empleados.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container py-4">
    <h2 class="mb-4">Editar Empleado</h2>

    <a href="index.php" class="btn btn-secondary mb-3">← Volver a la Lista de Empleados</a>

    <!-- Mostrar mensaje de error o éxito -->
    <?php if (isset($mensaje)): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <form action="editar.php?id=<?php echo $empleado['id_empleado']; ?>" method="POST">
        <div class="mb-3">
            <label for="nombre_empleado" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre_empleado" name="nombre_empleado" value="<?php echo $empleado['nombre_empleado']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="cargo_empleado" class="form-label">Cargo</label>
            <input type="cargo" class="form-control" id="cargo_empleado" name="cstgo_empleado" value="<?php echo $empleado['cargo_empleado']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="telefono_empleado" class="form-label">Teléfono</label>
            <input type="tel" class="form-control" id="telefono_empleado" name="telefono_empleado" value="<?php echo $empleado['telefono_empleado']; ?>" required>
        </div>

        <button type="submit" class="btn btn-warning">Actualizar Empleado</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


