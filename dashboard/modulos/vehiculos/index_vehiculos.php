<?php
// Incluir conexión a BD y navbar
include('../../includes/db.php');
include_once('../../includes/navbar.php');

// Traer vehículos con su propietario
$sql = "SELECT v.id_vehiculo, v.placa, v.marca, v.modelo, v.anio, v.tipo_vehiculo,
               c.nombre_cliente AS propietario
        FROM vehiculos v
        INNER JOIN clientes c ON v.id_cliente = c.id_cliente
        ORDER BY v.id_vehiculo DESC";

$resultado = $pdo->query($sql);
?>

<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h5 class="mb-0">Vehículos</h5>
        <a href="crear_vehiculo.php" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Nuevo Vehículo
        </a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Placa</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Tipo</th>
                    <th>Propietario</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($v = $resultado->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $v['id_vehiculo'] ?></td>
                    <td><?= htmlspecialchars($v['placa']) ?></td>
                    <td><?= htmlspecialchars($v['marca']) ?></td>
                    <td><?= htmlspecialchars($v['modelo']) ?></td>
                    <td><?= htmlspecialchars($v['anio']) ?></td>
                    <td><?= htmlspecialchars($v['tipo_vehiculo']) ?></td>
                    <td><?= htmlspecialchars($v['propietario']) ?></td>
                    <td>
                        <a href="editar_vehiculo.php?id=<?= $v['id_vehiculo'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar_vehiculo.php?id=<?= $v['id_vehiculo'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Seguro que deseas eliminar este vehículo?');">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
