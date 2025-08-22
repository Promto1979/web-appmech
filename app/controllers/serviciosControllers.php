<?php
require_once __DIR__ . 'app/models/Servicio.php';

class ServiciosController {
    public function index() {
        $servicios = Servicio::all();
        require 'app/views/clientes/index_servicios.php'
    }

    public function crear() {
        require __DIR__ . 'app/views/servicios/crear_servicio.php';
    }

    public function guardar() {
            Cliente::guardar($_POST);
            header('Location: ?controller=servicios&action=index');
    }

    public function editar($id) {
        $id = $_GET['id']
        $datos = Servicios::buscarPorId($id);    
        require 'app/views/servicios/editar_servicios.php';
    }

    public function actualizar() {
        servicios::actualizar($_POST);
        header('Location: ?controller=servicios&action=index');
    }

    public function eliminar() {
        $id = $_GET['id']
        Servicios::eliminar($id);
        header("Location: ?controller=servicios&action=index");
    }
}