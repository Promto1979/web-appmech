<?php
require_once __DIR__ . '/../../conexion.php';

class Venta {

    /**
     * Obtiene todas las ventas con los nombres de cliente y empleado.
     */
    public static function all() {
        $db = Conexion::Conectar();
        $sql = "SELECT v.id_venta, v.fecha_venta, v.total, v.estado,
                       c.nombre_cliente, c.apellido_cliente,
                       e.nombre_empleado, e.apellido_empleado
                FROM ventas v
                JOIN clientes c ON v.id_cliente = c.id_cliente
                JOIN empleados e ON v.id_empleado = e.id_empleado
                ORDER BY v.fecha_venta DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crea un nuevo registro de venta.
     */
    public static function create($data) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO ventas (id_cliente, id_empleado, total, estado) 
                VALUES (:id_cliente, :id_empleado, :total, :estado)";
        $stmt = $db->prepare($sql);
        
        $stmt->execute([
            ':id_cliente' => $data['id_cliente'],
            ':id_empleado' => $data['id_empleado'],
            ':total' => $data['total'],
            ':estado' => $data['estado']
        ]);

        // ✅ Devuelve el ID de la venta que acabamos de crear
        return $db->lastInsertId();
    }

    /**
     * ✅ NUEVO: Añade un registro a la tabla intermedia 'venta_servicios'
     */
    public static function addServicioToVenta($id_venta, $id_servicio, $precio) {
        $db = Conexion::Conectar();
        $sql = "INSERT INTO venta_servicios (id_venta, id_servicio, precio_unitario, cantidad) 
                VALUES (:id_venta, :id_servicio, :precio, 1)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':id_venta' => $id_venta,
            ':id_servicio' => $id_servicio,
            ':precio' => $precio
        ]);
    }

    /**
     * ✅ NUEVO: Busca una venta por su ID.
     */
    public static function find($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("SELECT * FROM ventas WHERE id_venta = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * ✅ NUEVO: Actualiza una venta existente.
     */
    public static function update($data) {
        $db = Conexion::Conectar();
        $sql = "UPDATE ventas SET id_cliente = :id_cliente, id_empleado = :id_empleado, total = :total, estado = :estado 
                WHERE id_venta = :id_venta";
        $stmt = $db->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * ✅ NUEVO: Elimina una venta.
     * Nota: Usar con precaución. Generalmente es mejor cambiar un estado a 'Anulada'.
     */
    public static function delete($id) {
        $db = Conexion::Conectar();
        $stmt = $db->prepare("DELETE FROM ventas WHERE id_venta = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * ✅ NUEVO: Obtiene el resumen de ventas para el dashboard.
     */
    public static function getResumenHoy() {
        $db = Conexion::Conectar();
        // Usamos CURDATE() para obtener solo los registros de la fecha actual
        $sql = "SELECT COUNT(*) AS total_ventas, SUM(total) AS ingresos_hoy 
                FROM ventas 
                WHERE DATE(fecha_venta) = CURDATE()";
        $stmt = $db->query($sql);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        // Aseguramos que no devuelva null si no hay ventas
        return [
            'total_ventas' => $resultado['total_ventas'] ?? 0,
            'ingresos_hoy' => $resultado['ingresos_hoy'] ?? 0
        ];
    }
  
}