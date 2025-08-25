<?php
include('../../includes/db.php');
include_once('../../includes/navbar.php');

// Cargar datos actuales
$id = $_GET['id'] ?? null;
if (!$id) { die("ID no válido."); }

$stmt = $pdo->prepare("SELECT * FROM vehiculos WHERE id_vehiculo = :id");
$stmt->execute([':id' => $id]);
$vehiculo = $stmt->fetch(PDO::FETCH_ASSOC);

$clientes = $pdo->query("SELECT id_cliente, nombre_cliente FROM clientes")->fetchAll(PDO::FETCH_ASSOC);

// Actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE vehiculos 
            SET placa=:placa, marca=:marca, modelo=:modelo, anio=:anio, 
                tipo_vehiculo=:tipo_vehiculo, id_cliente=:id_cliente
            WHERE id_vehiculo=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':placa' => $_POST['placa'],
        ':marca' => $_POST['marca'],
        ':modelo' => $_POST['modelo'],
        ':anio' => $_POST['anio'],
        ':tipo_vehiculo' => $_POST['tipo_vehiculo'],
        ':id_cliente' => $_POST['id_cliente'],
        ':id' => $_POST['id_vehiculo'],
    ]);
    header("Location: index_vehiculos.php");
    exit;
}
?>

<div class="container mt-4">
    <h2>Editar Vehículo</h2>
    <form method="POST">
        <input type="hidden" name="id_vehiculo" value="<?= $vehiculo['id_vehiculo'] ?>">
        <div class="mb-3">
            <label>Placa</label>
            <input type="text" name="placa" class="form-control" value="<?= $vehiculo['placa'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Marca</label>
            <input type="text" name="marca" class="form-control" value="<?= $vehiculo['marca'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Modelo</label>
            <input type="text" name="modelo" class="form-control" value="<?= $vehiculo['modelo'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Año</label>
            <input type="number" name="anio" class="form-control" value="<?= $vehiculo['anio'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Tipo de Vehículo</label>
            <input type="text" name="tipo_vehiculo" class="form-control" value="<?= $vehiculo['tipo_vehiculo'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Propietario</label>
            <select name="id_cliente" class="form-control" required>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c['id_cliente'] ?>" <?= $vehiculo['id_cliente'] == $c['id_cliente'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['nombre_cliente']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="index_vehiculos.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>