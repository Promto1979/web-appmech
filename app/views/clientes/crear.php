<?php include 'app/views/layout/header.php'; ?>
<h2>Agregar Cliente</h2>
<form method="post" action="?controller=clientes&action=guardar">
  <label>Nombre:</label><input type="text" name="nombre" required><br>
  <label>Apellido:</label><input type="text" name="apellido" required><br>
  <label>Teléfono:</label><input type="text" name="telefono" required><br>
  <label>Dirección:</label><input type="text" name="direccion" required><br>
  <button type="submit">Guardar</button>
</form>
<?php include 'app/views/layout/footer.php'; ?>
