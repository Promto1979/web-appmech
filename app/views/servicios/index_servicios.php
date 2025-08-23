<?php
require_once __DIR__ . '/../../../config/conexion.php';
$conn = Conexion::Conectar();

// Traer servicios con su tipo
$sql = "SELECT s.id_servicio, s.nombre_servicio, s.descripcion, s.precio, 
               ts.nombre_servicio AS tipo, s.estado
        FROM maestro_servicios s
        INNER JOIN tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio";
$stmt = $conn->query($sql);
$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h5 class="mb-0">Servicios</h5>
        <a href="?modulo=servicios&accion=crear" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Nuevo Servicio
        </a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($servicios as $s): ?>
                <tr>
                    <td><?= $s['id_servicio'] ?></td>
                    <td><?= htmlspecialchars($s['nombre_servicio']) ?></td>
                    <td><?= htmlspecialchars($s['descripcion']) ?></td>
                    <td>$<?= number_format($s['precio'], 2) ?></td>
                    <td><?= htmlspecialchars($s['tipo']) ?></td>
                    <td><?= $s['estado'] == 1 ? 'Activo' : 'Inactivo' ?></td>
                    <td>
                        <a href="?modulo=servicios&accion=editar&id=<?= $s['id_servicio'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="?modulo=servicios&accion=eliminar&id=<?= $s['id_servicio'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este servicio?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
