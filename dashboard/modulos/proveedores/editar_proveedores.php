<?php
require_once('../../includes/db.php');
include_once('../../includes/navbar.php');

// Si se recibe un id por GET, cargamos el proveedor correspondiente
if (isset($_GET['id'])) {
    $id_proveedor = $_GET['id'];

    // Consultamos los datos del proveedor
    $sql = "SELECT * FROM proveedores WHERE id_proveedor = :id_proveedor";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_proveedor' => $id_proveedor]);
    $proveedor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$proveedor) {
        die("Proveedor no encontrado.");
    }
}

// Si se recibe el formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre_proveedor'];
    $telefono = $_POST['telefono_proveedor'];
    $direccion = $_POST['direccion_proveedor'];
    $email = $_POST['email_proveedor'];

    // Validamos los campos
    if (empty($nombre) || empty($telefono) || empty($direccion) || empty($email)) {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        // Actualizamos los datos del proveedor
        $sql = "UPDATE proveedores SET nombre_proveedor = :nombre_proveedor, telefono_proveedor = :telefono_proveedor, direccion_proveedor = :direccion_proveedor, email_proveedor = :email_proveedor WHERE id_proveedor = :id_proveedor";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre_proveedor' => $nombre,
            ':telefono_proveedor' => $telefono,
            ':direccion_proveedor' => $direccion,
            ':email_proveedor' => $email,
            ':id_proveedoreedor' => $id_proveedor
        ]);

        // Redirigimos después de actualizar
        header('Location: index_proveedores.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proveedor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container py-4">
    <h2>Editar Proveedor</h2>

    <a href="index_proveedores.php" class="btn btn-secondary mb-3">← Volver a la Lista de Proveedores</a>

    <!-- Mostrar mensaje de error o éxito -->
    <?php if (isset($mensaje)): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <form action="editar_proveedores.php?id=<?php echo $proveedor['id_proveedor']; ?>" method="POST">
        <div class="mb-3">
            <label for="nombre_proveedor" class="form-label">Nombre del Proveedor</label>
            <input type="text" class="form-control" id="nombre_proveedor" name="nombre_proveedor" value="<?php echo $proveedor['nombre_proveedor']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="telefono_proveedor" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="telefono_proveedor" name="telefono_proveedor" value="<?php echo $proveedor['telefono_proveedor']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="direccion_proveedor" class="form-label">Dirección</label>
            <input type="text" class="form-control" id="direccion_proveedor" name="direccion_proveedor" value="<?php echo $proveedor['direccion_proveedor']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="email_proveedor" class="form-label">Correo Electrónico</label>
            <input type="email" class="form-control" id="email_proveedor" name="email_proveedor" value="<?php echo $proveedor['email_proveedor']; ?>" required>
        </div>

        <button type="submit" class="btn btn-warning">Actualizar Proveedor</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

