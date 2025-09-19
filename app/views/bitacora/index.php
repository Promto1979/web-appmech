<h1 class="mt-4">Bitácora de Actividad de Usuarios</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Bitácora</li>
</ol>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-history me-1"></i>Últimos 100 registros</div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Usuario</th>
                    <th>Acción Realizada</th>
                    <th>Dirección IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $registro): ?>
                <tr>
                    <td><?= htmlspecialchars($registro['fecha']) ?></td>
                    <td><?= htmlspecialchars($registro['nombre_usuario'] ?? 'Usuario no encontrado') ?></td>
                    <td><?= htmlspecialchars($registro['accion']) ?></td>
                    <td><?= htmlspecialchars($registro['ip_usuario']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>