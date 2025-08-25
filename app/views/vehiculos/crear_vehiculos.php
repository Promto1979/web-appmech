<h2>Nuevo Vehículo</h2>
<form method="POST" action="">
  <div class="form-group">
    <label>Placa</label>
    <input type="text" name="placa" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Marca</label>
    <input type="text" name="marca" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Modelo</label>
    <input type="text" name="modelo" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Año</label>
    <input type="number" name="anio" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Tipo de Vehículo</label>
    <input type="text" name="tipo_vehiculo" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Propietario</label>
    <select name="id_cliente" class="form-control">
      <?php
      $clientes = $this->vehiculo->db->query("SELECT id_cliente, nombre_cliente FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
      foreach ($clientes as $c) {
          echo "<option value='{$c['id_cliente']}'>{$c['nombre_cliente']}</option>";
      }
      ?>
    </select>
  </div>
  <button type="submit" class="btn btn-success">Guardar</button>
  <a href="index.php?ruta=vehiculos" class="btn btn-secondary">Cancelar</a>
</form>