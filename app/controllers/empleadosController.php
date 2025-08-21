<?php
require_once 'app/models/Empleado.php';

class EmpleadosController {
    private $model;

    public function __construct() {
        $this->model = new Empleado();
    }

    public function index() {
        $empleados = $this->model->all();
        include 'app/views/empleados/index.php';
    }

    public function crear() {
        include 'app/views/empleados/crear.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre_empleado'],
                'apellido' => $_POST['apellido_empleado'],
                'documento' => $_POST['documento_empleado'],
                'tipo_doc' => $_POST['id_tipo_doc'],
                'telefono' => $_POST['telefono'],
                'correo' => $_POST['correo'],
                'cargo' => $_POST['cargo']
            ];
            $this->model->guardar($data);
            header('Location: index.php?controller=empleados&action=index');
        }
    }

    public function editar() {
        $id = $_GET['id'];
        $empleado = $this->model->buscarPorId($id);
        include 'app/views/empleados/editar.php';
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id' => $_POST['id_empleado'],
                'nombre' => $_POST['nombre_empleado'],
                'apellido' => $_POST['apellido_empleado'],
                'documento' => $_POST['documento_empleado'],
                'tipo_doc' => $_POST['id_tipo_doc'],
                'telefono' => $_POST['telefono'],
                'correo' => $_POST['correo'],
                'cargo' => $_POST['cargo']
            ];
            $this->model->actualizar($data);
            header('Location: index.php?controller=empleados&action=index');
        }
    }

    public function eliminar() {
        $id = $_GET['id'];
        $this->model->eliminar($id);
        header('Location: index.php?controller=empleados&action=index');
    }
}
