<?php
require_once __DIR__ . '/../../config/conexion.php';

class ServiciosController
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::Conectar();
    }

    /** ✅ Listar todos los servicios */
    public function index()
    {
        $sql = "SELECT ms.id_servicio, ms.nombre_servicio, ms.descripcion, ms.precio, ms.estado, 
                       ts.nombre_servicio AS tipo_servicio
                FROM maestro_servicios ms
                JOIN tipo_servicio ts ON ms.id_tipo_servicio = ts.id_tipo_servicio
                ORDER BY ms.id_servicio DESC";
        $stmt = $this->db->query($sql);
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        include __DIR__ . '/../views/servicios/index_servicios.php';
    }

    /** ✅ Mostrar formulario de creación */
    public function crear()
    {
        $tipos = $this->db->query("SELECT * FROM tipo_servicio")->fetchAll(PDO::FETCH_ASSOC);
        include __DIR__ . '/../views/servicios/crear_servicio.php';
    }

    /** ✅ Guardar nuevo servicio */
    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sql = "INSERT INTO maestro_servicios (nombre_servicio, descripcion, precio, id_tipo_servicio, estado) 
                    VALUES (:nombre, :descripcion, :precio, :id_tipo, :estado)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':nombre' => $_POST['nombre_servicio'],
                ':descripcion' => $_POST['descripcion'],
                ':precio' => $_POST['precio'],
                ':id_tipo' => $_POST['id_tipo_servicio'],
                ':estado' => $_POST['estado']
            ]);
            header("Location: index.php?ruta=servicios");
            exit();
        }
    }

    /** ✅ Mostrar formulario de edición */
    public function editar($id)
    {
        $sql = "SELECT * FROM maestro_servicios WHERE id_servicio = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $servicio = $stmt->fetch(PDO::FETCH_ASSOC);

        $tipos = $this->db->query("SELECT * FROM tipo_servicio")->fetchAll(PDO::FETCH_ASSOC);

        include __DIR__ . '/../views/servicios/editar_servicio.php';
    }

    /** ✅ Actualizar servicio */
    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sql = "UPDATE maestro_servicios 
                    SET nombre_servicio = :nombre, descripcion = :descripcion, precio = :precio, 
                        id_tipo_servicio = :id_tipo, estado = :estado
                    WHERE id_servicio = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $_POST['id_servicio'],
                ':nombre' => $_POST['nombre_servicio'],
                ':descripcion' => $_POST['descripcion'],
                ':precio' => $_POST['precio'],
                ':id_tipo' => $_POST['id_tipo_servicio'],
                ':estado' => $_POST['estado']
            ]);
            header("Location: index.php?ruta=servicios");
            exit();
        }
    }

    /** ✅ Eliminar servicio */
    public function eliminar($id)
    {
        $sql = "DELETE FROM maestro_servicios WHERE id_servicio = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        header("Location: index.php?ruta=servicios");
        exit();
    }
}
