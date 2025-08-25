<h2>Editar Vehículo</h2>
<form method="POST" action="">
  <input type="hidden" name="id_vehiculo" value="<?= $vehiculo['id_vehiculo'] ?>">
  <div class="form-group">
    <label>Placa</label>
    <input type="text" name="placa" class="form-control" value="<?= $vehiculo['placa'] ?>" required>
  </div>
  <div class="form-group">
    <label>Marca</label>
    <input type="text" name="marca" class="form-control" value="<?= $vehiculo['marca'] ?>" required>
  </div>
  <div class="form-group">
    <label>Modelo</label>
    <input type="text" name="modelo" class="form-control" value="<?= $vehiculo['modelo'] ?>" required>
  </div>
  <div class="form-group">
    <label>Año</label>
    <input type="number" name="anio" class="form-control" value="<?= $vehiculo['anio'] ?>" required>
  </div>
  <div class="form-group">
    <label>Tipo de Vehículo</label>
    <input type="text" name="tipo_vehiculo" class="form-control" value="<?= $vehiculo['tipo_vehiculo'] ?>" required>
  </div>
  <div class="form-group">
    <label>Propietario</label>
    <select name="id_cliente" class="form-control">
      <?php
      $clientes = $this->vehiculo->db->query("SELECT id_cliente, nombre_cliente FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
      foreach ($clientes as $c) {
          $sel = $vehiculo['id_cliente'] == $c['id_cliente'] ? "selected" : "";
          echo "<option value='{$c['id_cliente']}' {$sel}>{$c['nombre_cliente']}</option>";
      }
      ?>
    </select>
  </div>
  <button type="submit" class="btn btn-success">Actualizar</button>
  <a href="index.php?ruta=vehiculos" class="btn btn-secondary">Cancelar</a>
</form>