<?php
require_once('../../includes/db.php');
include_once('../../includes/navbar.php');


// Obtener datos del cliente
$id = $_GET['id'];
$sql = "SELECT * FROM clientes WHERE id_cliente = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre_cliente'];
    $correo = $_POST['email_cliente'];
    $telefono = $_POST['telefono_cliente'];

    $sql = "UPDATE clientes SET nombre_cliente=?, email_cliente=?, telefono_cliente=? WHERE id_cliente=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $correo, $telefono, $id]);

    header('Location: index_clientes.php');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">


<div class="container mt-5">
    <h2 class="mb-4">Editar Cliente</h2>
    
    <form method="POST">
        <div class="mb-3">
            <label for="nombre_cliente" class="form-label">Nombre</label>
            <input type="text" name="nombre_cliente" id="nombre_cliente" class="form-control" value="<?php echo htmlspecialchars($cliente['nombre_cliente']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email_cliente" class="form-label">Correo</label>
            <input type="email" name="email_cliente" id="email_cliente" class="form-control" value="<?php echo htmlspecialchars($cliente['email_cliente']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="telefono_cliente" class="form-label">Teléfono</label>
            <input type="text" name="telefono_cliente" id="telefono_cliente" class="form-control" value="<?php echo htmlspecialchars($cliente['telefono_cliente']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
