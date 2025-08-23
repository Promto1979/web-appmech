<?php
include $_SERVER['DOCUMENT_ROOT'] . '/ventas_pro/includes/db.php';
include_once('../../includes/navbar.php');

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    
<div class="container mt-5">
    <h2 class="mb-4">Registrar Nueva Venta</h2>

    <form action="../../public/procesar_venta.php" method="POST">
    <div class="mb-3">
        <label for="id_cliente" class="form-label">Cliente</label>
        <select class="form-select" name="id_cliente" required>
            <option value="">Seleccione Cliente</option> <!-- Este valor debería ser vacío, no 0 -->
            <?php
            $clientes = $pdo->query("SELECT id_cliente, nombre_cliente FROM clientes")->fetchAll();
            foreach ($clientes as $cliente) {
                echo "<option value='{$cliente['id_cliente']}'>{$cliente['nombre_cliente']}</option>";
            }
            ?>
        </select>
>

    </div>

    <div class="mb-3">
        <label for="id_empleado" class="form-label">Empleado</label>
        <select class="form-select" name="id_empleado" required>
            <option value="">Seleccione Empleado</option>
            <?php
            $empleados = $pdo->query("SELECT id_empleado, nombre_empleado FROM empleado")->fetchAll();
            foreach ($empleados as $emp) {
                echo "<option value='{$emp['id_empleado']}'>{$emp['nombre_empleado']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="tipo_venta" class="form-label">Tipo de Venta</label>
        <select class="form-select" name="tipo_venta" required>
            <option value="">Seleccione Tipo</option>
            <?php
            $tipos = $pdo->query("SELECT tipo_venta, tipo_venta_nombre FROM tipo_venta")->fetchAll();
            foreach ($tipos as $tipo) {
                echo "<option value='{$tipo['tipo_venta']}'>{$tipo['tipo_venta_nombre']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="fecha_venta" class="form-label">Fecha de Venta</label>
        <input type="date" class="form-control" name="fecha_venta" required>
    </div>

    <h5>Producto</h5>
    <div class="row mb-3">
        <div class="col-md-4">
            <select class="form-select" name="productos[0][cod_elemento]" required>
                <option value="">Seleccione Producto</option>
                <?php
                $productos = $pdo->query("SELECT cod_elemento, nombre_elem FROM maestro_ele")->fetchAll();
                foreach ($productos as $producto) {
                    echo "<option value='{$producto['cod_elemento']}'>{$producto['nombre_elem']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="number" class="form-control" name="productos[0][cantidad]" placeholder="Cantidad" required>
        </div>
        <div class="col-md-4">
            <input type="number" class="form-control" name="productos[0][valor_unitario]" placeholder="Valor Unitario" required>
        </div>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-success">Guardar Venta</button>
        <a href="../../public/index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>



