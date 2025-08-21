<h2>Registrar Empleado</h2>
<form method="post" action="index.php?controller=empleados&action=guardar">
    <label>Nombre:</label><input type="text" name="nombre_empleado"><br>
    <label>Apellido:</label><input type="text" name="apellido_empleado"><br>
    <label>Documento:</label><input type="text" name="documento_empleado"><br>
    <label>Tipo de Documento:</label><input type="text" name="id_tipo_doc"><br>
    <label>Teléfono:</label><input type="text" name="telefono"><br>
    <label>Correo:</label><input type="email" name="correo"><br>
    <label>Cargo:</label><input type="text" name="cargo"><br>
    <button type="submit">Guardar</button>
</form>
