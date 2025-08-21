<?php
require_once('../../includes/db.php');
require_once('funciones_productos.php');
include_once('../../includes/navbar.php');

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Obtener todos los productos
$productos = obtenerProductos($pdo);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container py-4">

    <h2>Lista de Productos</h2>
    
    <a href="crear_productos.php" class="btn btn-primary mb-3">Agregar Nuevo Producto</a>

    <table class="table table-dark table-striped table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Stock</th>
                <th>Precio</th>
                <th>Tipo</th>
                <th>Presentación</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?php echo $producto['nombre_elem']; ?></td>
                    <td><?php echo $producto['stock_elem']; ?></td>
                    <td><?php echo $producto['valor_unid']; ?></td>
                    <td><?php echo $producto['tipo_prod']; ?></td>
                    <td><?php echo $producto['presenta_pro']; ?></td>
                    <td><?php echo ucfirst($producto['estad_pro']); ?></td>
                    <td>
                        <a href="editar_productos.php?id=<?php echo $producto['cod_elemento']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar_productos.php?id=<?php echo $producto['cod_elemento']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="../../public/index.php" class="btn btn-secondary mb-3">← Volver a Inicio</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

