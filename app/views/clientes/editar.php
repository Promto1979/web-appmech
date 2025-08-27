<?php include 'app/views/layout/header.php'; ?>
<h2>Editar Cliente</h2>
<form method="post" action="?controller=clientes&action=actualizar">
  <input type="hidden" name="id_cliente" value="<?= $datos['id_cliente'] ?>">
  <label>Nombre:</label><input type="text" name="nombre" value="<?= $datos['nombre'] ?>" required><br>
  <label>Apellido:</label><input type="text" name="apellido" value="<?= $datos['apellido'] ?>" required><br>
  <label>Teléfono:</label><input type="text" name="telefono" value="<?= $datos['telefono'] ?>" required><br>
  <label>Dirección:</label><input type="text" name="direccion" value="<?= $datos['direccion'] ?>" required><br>
  <button type="submit">Actualizar</button>
</form>
<?php include 'app/views/layout/footer.php'; ?>
