<h2>Nuevo Servicio</h2>
<form method="POST" action="">
  <div class="form-group">
    <label>Nombre del Servicio</label>
    <input type="text" name="nombre_servicio" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Descripción</label>
    <textarea name="descripcion" class="form-control" required></textarea>
  </div>
  <div class="form-group">
    <label>Precio</label>
    <input type="number" step="0.01" name="precio" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Guardar</button>
  <a href="index.php?ruta=servicios" class="btn btn-secondary">Cancelar</a>
</form>