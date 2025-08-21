<?php include 'app/views/layout/header.php'; ?>
<h2>Listado de Clientes</h2>
<a href="?controller=clientes&action=crear">Agregar Cliente</a>
<table border="1">
  <tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Apellido</th>
    <th>Teléfono</th>
    <th>Dirección</th>
    <th>Acciones</th>
  </tr>
  <?php foreach ($clientes as $cliente): ?>
    <tr>
      <td><?= $cliente['id_cliente'] ?></td>
      <td><?= $cliente['nombre'] ?></td>
      <td><?= $cliente['apellido'] ?></td>
      <td><?= $cliente['telefono'] ?></td>
      <td><?= $cliente['direccion'] ?></td>
      <td>
        <a href="?controller=clientes&action=editar&id=<?= $cliente['id_cliente'] ?>">Editar</a>
        <a href="?controller=clientes&action=eliminar&id=<?= $cliente['id_cliente'] ?>" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
<?php include 'app/views/layout/footer.php'; ?>
