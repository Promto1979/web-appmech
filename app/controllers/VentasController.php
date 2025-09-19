<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Empleado.php';
require_once __DIR__ . '/../models/Servicio.php'; // ✅ Se incluye el modelo correcto

class VentasController extends BaseController {

    public function index() {
        $ventas = Venta::all();
        $this->render('ventas/index', [
            'ventas' => $ventas,
            'titulo' => 'Gestión de Ventas'
        ]);
    }

    public function create() {
        $clientes = Cliente::all();
        $empleados = Empleado::all();
        $servicios = Servicio::all(); 

        $this->render('ventas/crear', [
            'clientes' => $clientes,
            'empleados' => $empleados,
            'servicios' => $servicios,
            'titulo' => 'Registrar Nueva Venta'
        ]);
    }

    public function store() {
        // 1. Guardar los datos principales de la venta
        $dataVenta = [
            'id_cliente' => $_POST['id_cliente'] ?? 0,
            'id_empleado' => $_POST['id_empleado'] ?? 0,
            'total' => $_POST['total'] ?? 0.0,
            'estado' => 'Completada' // Estado por defecto
        ];
        
        // El método create() ahora debe devolver el ID de la nueva venta
        $nuevaVentaId = Venta::create($dataVenta);

        // 2. Si la venta se creó, guardamos el servicio asociado
        if ($nuevaVentaId) {
            $idServicio = $_POST['id_servicio'] ?? 0;
            if ($idServicio > 0) {
                Venta::addServicioToVenta($nuevaVentaId, $idServicio, $_POST['total']);
            }
        }
        
        $this->redirect('ventas');
    }
}