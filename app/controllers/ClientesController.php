<?php
require_once 'app/models/Cliente.php';

class ClientesController {
    public function index() {
        $clientes = Cliente::all();
        require 'app/views/clientes/index.php';
    }

    public function crear() {
        require 'app/views/clientes/crear.php';
    }

    public function guardar() {
        Cliente::guardar($_POST);
        header('Location: ?controller=clientes&action=index');
    }

    public function editar() {
        $id = $_GET['id'];
        $datos = Cliente::buscarPorId($id);
        require 'app/views/clientes/editar.php';
    }

    public function actualizar() {
        Cliente::actualizar($_POST);
        header('Location: ?controller=clientes&action=index');
    }

    public function eliminar() {
        $id = $_GET['id'];
        Cliente::eliminar($id);
        header('Location: ?controller=clientes&action=index');
    }
}
