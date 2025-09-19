<h1 class="mt-4">Resultados de Búsqueda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Búsqueda</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-search me-1"></i>
        Realizar otra búsqueda
    </div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>buscar" method="GET" class="d-flex">
            <input class="form-control form-control-lg me-2" type="search" name="q" placeholder="Buscar por placa, documento o nombre..." value="<?= htmlspecialchars($terminoBusqueda) ?>">
            <button class="btn btn-lg btn-success" type="submit">Buscar</button>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Resultados para: <strong><?= htmlspecialchars($terminoBusqueda) ?></strong>
    </div>
    <div class="card-body">
        <?php if (empty($resultados['clientes']) && empty($resultados['vehiculos'])): ?>
            <p class="text-center">No se encontraron resultados para tu búsqueda.</p>
        <?php else: ?>
            
            <?php if (!empty($resultados['clientes'])): ?>
                <h4>Clientes Encontrados</h4>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Documento</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($resultados['clientes'] as $cliente): ?>
                        <tr>
                            <td><?= htmlspecialchars($cliente['nombre_cliente'] . ' ' . $cliente['apellido_cliente']) ?></td>
                            <td><?= htmlspecialchars($cliente['documento_cliente'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($cliente['correo'] ?? 'N/A') ?></td>
                            <td><a href="<?= BASE_URL ?>clientes/editar/<?= $cliente['id_cliente'] ?>" class="btn btn-sm btn-warning">Ver/Editar</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <?php if (!empty($resultados['vehiculos'])): ?>
                <h4 class="mt-3">Vehículos Encontrados</h4>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Placa</th>
                            <th>Marca</th>
                            <th>Propietario</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($resultados['vehiculos'] as $vehiculo): ?>
                        <tr>
                            <td><?= htmlspecialchars($vehiculo['placa']) ?></td>
                            <td><?= htmlspecialchars($vehiculo['marca']) ?></td>
                            <td><?= htmlspecialchars($vehiculo['nombre_cliente'] . ' ' . $vehiculo['apellido_cliente']) ?></td>
                            <td><a href="<?= BASE_URL ?>vehiculos/editar/<?= $vehiculo['id_vehiculo'] ?>" class="btn btn-sm btn-warning">Ver/Editar</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</div>