<?php
include('../../includes/db.php');
include_once('../../includes/navbar.php');

// Cargar clientes
$clientes = $pdo->query("SELECT id_cliente, nombre_cliente FROM clientes")->fetchAll(PDO::FETCH_ASSOC);

// Insertar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO vehiculos (placa, marca, modelo, anio, tipo_vehiculo, id_cliente)
            VALUES (:placa, :marca, :modelo, :anio, :tipo_vehiculo, :id_cliente)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':placa' => $_POST['placa'],
        ':marca' => $_POST['marca'],
        ':modelo' => $_POST['modelo'],
        ':anio' => $_POST['anio'],
        ':tipo_vehiculo' => $_POST['tipo_vehiculo'],
        ':id_cliente' => $_POST['id_cliente'],
    ]);
    header("Location: index_vehiculos.php");
    exit;
}
?>

<div class="container mt-4">
    <h2>Nuevo Vehículo</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Placa</label>
            <input type="text" name="placa" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Marca</label>
            <input type="text" name="marca" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Modelo</label>
            <input type="text" name="modelo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Año</label>
            <input type="number" name="anio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tipo de Vehículo</label>
            <input type="text" name="tipo_vehiculo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Propietario</label>
            <select name="id_cliente" class="form-control" required>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c['id_cliente'] ?>"><?= htmlspecialchars($c['nombre_cliente']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index_vehiculos.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
