<?php
include $_SERVER['DOCUMENT_ROOT'] . '/ventas_pro/includes/db.php';
include_once('../../includes/navbar.php');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Servicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    <h2 class="mb-4">Registrar Nuevo Servicio</h2>

    <form action="guardar_servicio.php" method="POST">
        
        <!-- Nombre -->
        <div class="mb-3">
            <label for="nombre_servicio" class="form-label">Nombre del Servicio</label>
            <input type="text" class="form-control" name="nombre_servicio" id="nombre_servicio" required>
        </div>

        <!-- Descripción -->
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" id="descripcion" rows="3" required></textarea>
        </div>

        <!-- Precio -->
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" class="form-control" name="precio" id="precio" min="0" step="0.01" required>
        </div>

        <!-- Tipo de Servicio -->
        <div class="mb-3">
            <label for="id_tipo_servicio" class="form-label">Tipo de Servicio</label>
            <select class="form-select" name="id_tipo_servicio" id="id_tipo_servicio" required>
                <option value="">Seleccione Tipo</option>
                <?php
                $tipos = $pdo->query("SELECT id_tipo_servicio, nombre_servicio FROM tipo_servicio")->fetchAll();
                foreach ($tipos as $tipo) {
                    echo "<option value='{$tipo['id_tipo_servicio']}'>" . htmlspecialchars($tipo['nombre_servicio']) . "</option>";
                }
                ?>
            </select>
        </div>

        <!-- Estado -->
        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select class="form-select" name="estado" id="estado" required>
                <option value="">Seleccione Estado</option>
                <option value="activo">Activo</option>
                <option value="inactivo">Inactivo</option>
            </select>
        </div>

        <!-- Botones -->
        <div class="mb-3">
            <button type="submit" class="btn btn-success">Guardar Servicio</button>
            <a href="index_servicios.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>