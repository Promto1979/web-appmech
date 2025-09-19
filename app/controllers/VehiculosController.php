<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Vehiculo.php';
require_once __DIR__ . '/../models/Cliente.php'; // Para el formulario

class VehiculosController extends BaseController {

    public function index() {
        $vehiculos = Vehiculo::all();
        $this->render('vehiculos/index', [
            'vehiculos' => $vehiculos,
            'titulo' => 'Gestión de Vehículos'
        ]);
    }

    public function create() {
        // Obtenemos los clientes para el menú desplegable del formulario
        $clientes = Cliente::all();
        
        $this->render('vehiculos/crear', [
            'clientes' => $clientes,
            'titulo' => 'Añadir Nuevo Vehículo'
        ]);
    }

    public function store() {
        $data = [
            'id_cliente' => $_POST['id_cliente'] ?? 0,
            'placa' => $_POST['placa'] ?? '',
            'marca' => $_POST['marca'] ?? '',
            'modelo' => $_POST['modelo'] ?? '',
            'anio' => $_POST['anio'] ?? date('Y'),
            'tipo_vehiculo' => $_POST['tipo_vehiculo'] ?? ''
        ];
        Vehiculo::create($data);
        $this->redirect('vehiculos');
    }
}