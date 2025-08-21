<h2>Editar Empleado</h2>
<form method="post" action="index.php?controller=empleados&action=actualizar">
    <input type="hidden" name="id_empleado" value="<?= $empleado['id_empleado'] ?>">
    <label>Nombre:</label><input type="text" name="nombre_empleado" value="<?= $empleado['nombre_empleado'] ?>"><br>
    <label>Apellido:</label><input type="text" name="apellido_empleado" value="<?= $empleado['apellido_empleado'] ?>"><br>
    <label>Documento:</label><input type="text" name="documento_empleado" value="<?= $empleado['documento_empleado'] ?>"><br>
    <label>Tipo de Documento:</label><input type="text" name="id_tipo_doc" value="<?= $empleado['id_tipo_doc'] ?>"><br>
    <label>Teléfono:</label><input type="text" name="telefono" value="<?= $empleado['telefono'] ?>"><br>
    <label>Correo:</label><input type="email" name="correo" value="<?= $empleado['correo'] ?>"><br>
    <label>Cargo:</label><input type="text" name="cargo" value="<?= $empleado['cargo'] ?>"><br>
    <button type="submit">Actualizar</button>
</form>
