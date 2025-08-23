<?php
require_once __DIR__ . '/../../config/conexion.php';

class TipoServiciosController {

    public function index() {
        $conn = Conexion::Conectar();
        $sql = "SELECT * FROM tipo_servicio";
        $stmt = $conn->query($sql);
        $tipos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/tipo_servicio/index.php';
    }

    public function crear() {
        require_once __DIR__ . '/../views/tipo_servicio/crear.php';
    }

    public function guardar() {
        $conn = Conexion::Conectar();
        $sql = "INSERT INTO tipo_servicio (nombre_servicio, descripcion) VALUES (:nombre, :descripcion)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nombre', $_POST['nombre_servicio']);
        $stmt->bindParam(':descripcion', $_POST['descripcion']);
        $stmt->execute();

        header("Location: index.php?ruta=tipo_servicio");
    }

    public function editar($id) {
        $conn = Conexion::Conectar();
        $stmt = $conn->prepare("SELECT * FROM tipo_servicio WHERE id_tipo_servicio=:id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $tipo = $stmt->fetch(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/tipo_servicio/editar.php';
    }

    public function actualizar() {
        $conn = Conexion::Conectar();
        $sql = "UPDATE tipo_servicio SET nombre_servicio=:nombre, descripcion=:descripcion WHERE id_tipo_servicio=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $_POST['id_tipo_servicio']);
        $stmt->bindParam(':nombre', $_POST['nombre_servicio']);
        $stmt->bindParam(':descripcion', $_POST['descripcion']);
        $stmt->execute();

        header("Location: index.php?ruta=tipo_servicio");
    }

    public function eliminar($id) {
        $conn = Conexion::Conectar();
        $stmt = $conn->prepare("DELETE FROM tipo_servicio WHERE id_tipo_servicio=:id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        header("Location: index.php?ruta=tipo_servicio");
    }
}