<?php
require_once __DIR__ . '/../../config/conexion.php';

class Servicio
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::Conectar();
    }

    /** ✅ Listar todos los servicios */
    public function obtenerServicios()
    {
        $sql = "SELECT ms.id_servicio, ms.nombre_servicio, ms.descripcion, ms.precio, ms.estado, 
                       ts.nombre_servicio AS tipo_servicio
                FROM maestro_servicios ms
                JOIN tipo_servicio ts ON ms.id_tipo_servicio = ts.id_tipo_servicio
                ORDER BY ms.id_servicio DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Obtener todos los tipos de servicio */
    public function obtenerTipos()
    {
        $sql = "SELECT * FROM tipo_servicio ORDER BY nombre_servicio ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Buscar un servicio por ID */
    public function obtenerServicioPorId($id)
    {
        $sql = "SELECT * FROM maestro_servicios WHERE id_servicio = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Crear un nuevo servicio */
    public function crearServicio($nombre, $descripcion, $precio, $id_tipo_servicio, $estado)
    {
        $sql = "INSERT INTO maestro_servicios (nombre_servicio, descripcion, precio, id_tipo_servicio, estado)
                VALUES (:nombre, :descripcion, :precio, :id_tipo, :estado)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':precio' => $precio,
            ':id_tipo' => $id_tipo_servicio,
            ':estado' => $estado
        ]);
    }

    /** ✅ Actualizar un servicio existente */
    public function actualizarServicio($id, $nombre, $descripcion, $precio, $id_tipo_servicio, $estado)
    {
        $sql = "UPDATE maestro_servicios
                SET nombre_servicio = :nombre, descripcion = :descripcion, precio = :precio,
                    id_tipo_servicio = :id_tipo, estado = :estado
                WHERE id_servicio = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':precio' => $precio,
            ':id_tipo' => $id_tipo_servicio,
            ':estado' => $estado
        ]);
    }

    /** ✅ Eliminar un servicio */
    public function eliminarServicio($id)
    {
        $sql = "DELETE FROM maestro_servicios WHERE id_servicio = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
