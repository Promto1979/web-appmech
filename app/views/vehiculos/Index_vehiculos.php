<?php
// index_vehiculos.php

// Asegurar que la conexión y el controlador estén disponibles
require_once __DIR__ . '/../../../config/conexion.php';
require_once __DIR__ . '/../../../app/controllers/VehiculosController.php';

// Crear instancia del controlador
$controller = new VehiculosController();

// Detectar la acción desde GET (si no se pasa, mostrar listado)
$accion = $_GET['accion'] ?? 'index';
$id     = $_GET['id'] ?? null;

switch ($accion) {
    case 'crear':
        $controller->crear();
        break;

    case 'guardar':
        $controller->guardar();
        break;

    case 'editar':
        if ($id) {
            $controller->editar($id);
        } else {
            echo "<div class='alert alert-danger'>Falta ID de vehículo para editar.</div>";
        }
        break;

    case 'actualizar':
        $controller->actualizar();
        break;

    case 'eliminar':
        if ($id) {
            $controller->eliminar($id);
        } else {
            echo "<div class='alert alert-danger'>Falta ID de vehículo para eliminar.</div>";
        }
        break;

    default:
        $controller->index();
        break;
}
