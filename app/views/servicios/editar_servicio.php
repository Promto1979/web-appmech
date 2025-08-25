<?php
// Traer tipos de servicio
require_once __DIR__ . '/../../../config/conexion.php';
$conn = Conexion::Conectar();
$tipos = $conn->query("SELECT * FROM tipo_servicio")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card shadow">
  <div class="card-header bg-warning text-dark">
    <h5 class="mb-0">Editar Servicio</h5>
  </div>
  <div class="card-body">
    <form method="POST" action="index.php?ruta=servicios&accion=actualizar">
      <!-- ID oculto -->
      <input type="hidden" name="id_servicio" value="<?= $servicio['id_servicio'] ?>">

      <div class="mb-3">
        <label class="form-label">Nombre del Servicio</label>
        <input type="text" name="nombre_servicio" 
               class="form-control" 
               value="<?= htmlspecialchars($servicio['nombre_servicio']) ?>" 
               required>
      </div>

      <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" 
                  class="form-control" rows="3" required><?= htmlspecialchars($servicio['descripcion']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" step="0.01" name="precio" 
               class="form-control" 
               value="<?= htmlspecialchars($servicio['precio']) ?>" 
               required>
      </div>

      <div class="mb-3">
        <label class="form-label">Tipo de Servicio</label>
        <select name="id_tipo_servicio" class="form-select" required>
          <?php foreach ($tipos as $t): ?>
            <option value="<?= $t['id_tipo_servicio'] ?>" 
              <?= $t['id_tipo_servicio'] == $servicio['id_tipo_servicio'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($t['nombre_servicio']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select" required>
          <option value="1" <?= $servicio['estado'] == 1 ? 'selected' : '' ?>>Activo</option>
          <option value="0" <?= $servicio['estado'] == 0 ? 'selected' : '' ?>>Inactivo</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success">
        <i class="fas fa-save"></i> Actualizar
      </button>
      <a href="index.php?ruta=servicios" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Cancelar
      </a>
    </form>
  </div>
</div>