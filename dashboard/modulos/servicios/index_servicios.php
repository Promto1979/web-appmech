<h2>Gestión de Servicios</h2>
<a href="index.php?modulo=servicios&accion=crear" class="btn btn-primary">Nuevo Servicio</a>
<table class="table table-bordered mt-3">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Descripción</th>
      <th>Precio</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($servicios)): ?>
      <?php foreach ($servicios as $servicio): ?>
        <tr>
          <td><?= $servicio['id_servicio'] ?></td>
          <td><?= $servicio['nombre_servicio'] ?></td>
          <td><?= $servicio['descripcion'] ?></td>
          <td><?= $servicio['precio'] ?></td>
          <td>
            <a href="index.php?modulo=servicios&accion=editar&id=<?= $servicio['id_servicio'] ?>" class="btn btn-sm btn-warning">Editar</a>
            <a href="index.php?modulo=servicios&accion=eliminar&id=<?= $servicio['id_servicio'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este servicio?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="5" class="text-center">No hay servicios registrados.</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

