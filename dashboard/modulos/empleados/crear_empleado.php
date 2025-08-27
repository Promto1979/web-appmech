<?php
<?php
require_once __DIR__ . '/../../../config/config.php';
require_once '../../../app/controllers/EmpleadosController.php';

use App\Controllers\EmpleadosController;

$controller = new EmpleadosController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store($_POST);
    header("Location: ?modulo=empleados");
    exit;
}
?>

<h2>Registrar Nuevo Empleado</h2>

<form method="post" class="mt-3">
    <div class="form-group">
        <label>Nombre:</label>
        <input type="text" name="nombre_empleado" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Apellido:</label>
        <input type="text" name="apellido_empleado" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Documento:</label>
        <input type="text" name="documento_empleado" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Tipo de Documento:</label>
        <input type="number" name="id_tipo_doc" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Teléfono:</label>
        <input type="text" name="telefono" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Correo:</label>
        <input type="email" name="correo" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Cargo:</label>
        <input type="text" name="cargo" class="form-control" required>
    </div>
    <br>
    <button type="submit" class="btn btn-success">Registrar</button>
    <a href="?modulo=empleados" class="btn btn-secondary">Cancelar</a>
</form>
