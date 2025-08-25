<?php
// Traer tipos de servicio desde la BD
require_once __DIR__ . '/../../../config/conexion.php';
$conn = Conexion::Conectar();
$tipos = $conn->query("SELECT * FROM tipo_servicio")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card shadow">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0">Nuevo Servicio</h5>
  </div>
  <div class="card-body">
    <form method="POST" action="index.php?ruta=servicios&accion=guardar">
      
      <div class="mb-3">
        <label class="form-label">Nombre del Servicio</label>
        <input type="text" name="nombre_servicio" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Tipo de Servicio</label>
        <select name="id_tipo_servicio" class="form-select" required>
          <option value="">-- Seleccione --</option>
          <?php foreach ($tipos as $t): ?>
            <option value="<?= $t['id_tipo_servicio'] ?>">
              <?= htmlspecialchars($t['nombre_servicio']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select" required>
          <option value="1">Activo</option>
          <option value="0">Inactivo</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success">
        <i class="fas fa-save"></i> Guardar
      </button>
      <a href="index.php?ruta=servicios" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Cancelar
      </a>
    </form>
  </div>
</div>