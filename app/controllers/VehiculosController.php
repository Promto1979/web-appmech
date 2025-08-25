<?php
// app/controllers/VehiculosController.php
require_once __DIR__ . '/../models/Vehiculo.php';

class VehiculosController {
    private $vehiculo;

    public function __construct() {
        $this->vehiculo = new Vehiculo();
    }

    public function index() {
        $vehiculos = $this->vehiculo->obtenerTodos();
        include __DIR__ . '/../views/vehiculos/index_vehiculos.php';
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->vehiculo->crear([
                ':placa' => $_POST['placa'],
                ':marca' => $_POST['marca'],
                ':modelo' => $_POST['modelo'],
                ':anio' => $_POST['anio'],
                ':tipo_vehiculo' => $_POST['tipo_vehiculo'],
                ':id_cliente' => $_POST['id_cliente']
            ]);
            header("Location: index.php?ruta=vehiculos");
            exit;
        }
        include __DIR__ . '/../views/vehiculos/crear_vehiculo.php';
    }

    public function editar($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->vehiculo->actualizar([
                ':id' => $_POST['id_vehiculo'],
                ':placa' => $_POST['placa'],
                ':marca' => $_POST['marca'],
                ':modelo' => $_POST['modelo'],
                ':anio' => $_POST['anio'],
                ':tipo_vehiculo' => $_POST['tipo_vehiculo'],
                ':id_cliente' => $_POST['id_cliente']
            ]);
            header("Location: index.php?ruta=vehiculos");
            exit;
        }
        $vehiculo = $this->vehiculo->obtenerPorId($id);
        include __DIR__ . '/../views/vehiculos/editar_vehiculo.php';
    }

    public function eliminar($id) {
        $this->vehiculo->eliminar($id);
        header("Location: index.php?ruta=vehiculos");
        exit;
    }
}