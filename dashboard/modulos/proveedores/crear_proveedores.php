<?php
require_once(__DIR__ . '/../../../conexion.php'); // Ruta correcta al archivo de conexión

$pdo = Conexion::Conectar(); // Conexión a la base de datos

// Si el formulario se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre_proveedor'];
    $telefono = $_POST['telefono_proveedor'];
    $direccion = $_POST['direccion_proveedor'];
    $email = $_POST['email_proveedor'];

    // Validamos los campos
    if (empty($nombre) || empty($telefono) || empty($direccion) || empty($email)) {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        // Insertamos el nuevo proveedor
        $sql = "INSERT INTO proveedores (nombre_proveedor, telefono_proveedor, direccion_proveedor, email_proveedor)
                VALUES (:nombre_proveedor, :telefono_proveedor, :direccion_proveedor, :email_proveedor)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre_proveedor' => $nombre,
            ':telefono_proveedor' => $telefono,
            ':direccion_proveedor' => $direccion,
            ':email_proveedor' => $email
        ]);

        // Redirigimos después de agregar
        header('Location: ../../index.php?modulo=proveedores');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Proveedor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container py-4">
    <h2>Agregar Proveedor</h2>

    <a href="../dashboard/index.php?modulo=proveedores" class="btn btn-secondary mb-3">← Volver a la Lista de Proveedores</a>

    <!-- Mostrar mensaje de error -->
    <?php if (isset($mensaje)): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="nombre_proveedor" class="form-label">Nombre del Proveedor</label>
            <input type="text" class="form-control" id="nombre_proveedor" name="nombre_proveedor" required>
        </div>

        <div class="mb-3">
            <label for="telefono_proveedor" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="telefono_proveedor" name="telefono_proveedor" required>
        </div>

        <div class="mb-3">
            <label for="direccion_proveedor" class="form-label">Dirección</label>
            <input type="text" class="form-control" id="direccion_proveedor" name="direccion_proveedor" required>
        </div>

        <div class="mb-3">
            <label for="email_proveedor" class="form-label">Correo Electrónico</label>
            <input type="email" class="form-control" id="email_proveedor" name="email_proveedor" required>
        </div>

        <button type="submit" class="btn btn-primary">Agregar Proveedor</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

