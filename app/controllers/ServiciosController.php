<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Servicio.php';

class ServiciosController extends BaseController {

    public function index() {
        $servicios = Servicio::all();
        $this->render('servicios/index', [
            'servicios' => $servicios,
            'titulo' => 'Gestión de Servicios'
        ]);
    }

    public function create() {
        $tipos = Servicio::getTipos();
        $this->render('servicios/crear', [
            'tipos' => $tipos,
            'titulo' => 'Crear Nuevo Servicio'
        ]);
    }

    public function store() {
        $data = [
            ':nombre' => $_POST['nombre_servicio'] ?? '',
            ':descripcion' => $_POST['descripcion'] ?? '',
            ':precio' => $_POST['precio'] ?? 0.00,
            ':id_tipo' => $_POST['id_tipo_servicio'] ?? 0
        ];
        Servicio::create($data);
        $this->redirect('servicios');
    }
    
    public function edit($id) {
        $servicio = Servicio::find($id);
        $tipos = Servicio::getTipos();
        $this->render('servicios/editar', [
            'servicio' => $servicio,
            'tipos' => $tipos,
            'titulo' => 'Editar Servicio'
        ]);
    }

    public function update() {
        $data = [
            ':id' => $_POST['id_servicio'] ?? 0,
            ':nombre' => $_POST['nombre_servicio'] ?? '',
            ':descripcion' => $_POST['descripcion'] ?? '',
            ':precio' => $_POST['precio'] ?? 0.00,
            ':id_tipo' => $_POST['id_tipo_servicio'] ?? 0
        ];
        Servicio::update($data);
        $this->redirect('servicios');
    }
    
    public function destroy($id) {
        Servicio::delete($id);
        $this->redirect('servicios');
    }
}