<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Proveedor.php';

class ProveedoresController extends BaseController {

    public function index() {
        $proveedores = Proveedor::all();
        $this->render('proveedores/index', [
            'proveedores' => $proveedores,
            'titulo' => 'Gestión de Proveedores'
        ]);
    }

    public function create() {
        $this->render('proveedores/crear', ['titulo' => 'Añadir Nuevo Proveedor']);
    }

    public function store() {
        $data = [
            ':nombre' => $_POST['nombre_proveedor'] ?? '',
            ':contacto' => $_POST['contacto'] ?? '',
            ':telefono' => $_POST['telefono'] ?? '',
            ':correo' => $_POST['correo'] ?? '',
            ':direccion' => $_POST['direccion'] ?? ''
        ];
        Proveedor::create($data);
        $this->redirect('proveedores');
    }
    
    public function edit($id) {
        $proveedor = Proveedor::find($id);
        $this->render('proveedores/editar', [
            'proveedor' => $proveedor,
            'titulo' => 'Editar Proveedor'
        ]);
    }

    public function update() {
        $data = [
            ':id' => $_POST['id_proveedor'] ?? 0,
            ':nombre' => $_POST['nombre_proveedor'] ?? '',
            ':contacto' => $_POST['contacto'] ?? '',
            ':telefono' => $_POST['telefono'] ?? '',
            ':correo' => $_POST['correo'] ?? '',
            ':direccion' => $_POST['direccion'] ?? ''
        ];
        Proveedor::update($data);
        $this->redirect('proveedores');
    }
    
    public function destroy($id) {
        Proveedor::delete($id);
        $this->redirect('proveedores');
    }
}