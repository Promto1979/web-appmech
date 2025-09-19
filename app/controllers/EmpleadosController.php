<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Empleado.php';

class EmpleadosController extends BaseController {

    public function index() {
        $empleados = Empleado::all();
        $this->render('empleados/index', [
            'empleados' => $empleados,
            'titulo' => 'Gestión de Empleados'
        ]);
    }

    public function create() {
        $this->render('empleados/crear', ['titulo' => 'Añadir Nuevo Empleado']);
    }

    public function store() {
        $data = [
            'nombre_empleado' => $_POST['nombre_empleado'] ?? '',
            'apellido_empleado' => $_POST['apellido_empleado'] ?? '',
            'documento_empleado' => $_POST['documento_empleado'] ?? '',
            'correo' => $_POST['correo'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'cargo' => $_POST['cargo'] ?? ''
        ];
        Empleado::create($data);
        $this->redirect('empleados');
    }
    
    public function edit($id) {
        $empleado = Empleado::find($id);
        $this->render('empleados/editar', [
            'empleado' => $empleado,
            'titulo' => 'Editar Empleado'
        ]);
    }

    public function update() {
        $data = [
            'id_empleado' => $_POST['id_empleado'] ?? 0,
            'nombre_empleado' => $_POST['nombre_empleado'] ?? '',
            'apellido_empleado' => $_POST['apellido_empleado'] ?? '',
            'documento_empleado' => $_POST['documento_empleado'] ?? '',
            'correo' => $_POST['correo'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'cargo' => $_POST['cargo'] ?? ''
        ];
        Empleado::update($data);
        $this->redirect('empleados');
    }
    
    public function destroy($id) {
        Empleado::delete($id);
        $this->redirect('empleados');
    }
}