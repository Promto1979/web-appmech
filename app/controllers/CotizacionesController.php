<?php
// app/controllers/CotizacionesController.php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Cotizacion.php';
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Empleado.php';
require_once __DIR__ . '/../models/Servicio.php';
require_once __DIR__ . '/../models/Vehiculo.php';

class CotizacionesController extends BaseController {

    public function index() {
        $cotizaciones = Cotizacion::all();
        $this->render('cotizaciones/index', [
            'cotizaciones' => $cotizaciones,
            'titulo' => 'Gestión de Cotizaciones'
        ]);
    }

    /**
     * ✅ MÉTODO COMPLETADO: Prepara todos los datos para el formulario.
     */
    public function create() {
        // Obtiene todos los datos que los menús desplegables necesitan
        $clientes = Cliente::all();
        $empleados = Empleado::all();
        $servicios = Servicio::all();
        $vehiculos = Vehiculo::all();

        // Llama a la vista y le pasa todos los datos
        $this->render('cotizaciones/crear', [
            'clientes' => $clientes,
            'empleados' => $empleados,
            'servicios' => $servicios, // <-- Esta línea era la que probablemente faltaba
            'vehiculos' => $vehiculos,
            'titulo' => 'Crear Nueva Cotización'
        ]);
    }
    
    public function edit($id_cotizacion) {
        $datosCotizacion = Cotizacion::findWithDetails($id_cotizacion);

        if (!$datosCotizacion || empty($datosCotizacion['cotizacion'])) {
            $_SESSION['flash_error'] = 'Cotización no encontrada.';
            $this->redirect('cotizaciones');
            return;
        }

    // Obtenemos las listas completas para los menús desplegables
        $clientes = Cliente::all();
        $empleados = Empleado::all();
        $servicios = Servicio::all();
        $vehiculos = Vehiculo::all();

        $this->render('cotizaciones/editar', [
            'cotizacion' => $datosCotizacion['cotizacion'],
            'servicios_cotizados' => $datosCotizacion['servicios'],
            'clientes' => $clientes,
            'empleados' => $empleados,
            'servicios' => $servicios,
            'vehiculos' => $vehiculos,
            'titulo' => 'Editar Cotización'
        ]);
    }
    
    public function update() {
        if (session_status() === PHP_SESSION_NONE) session_start();
    
        $id_cotizacion = $_POST['id_cotizacion'] ?? 0;
        if (!$id_cotizacion) {
            $_SESSION['flash_error'] = 'ID de cotización no válido.';
            $this->redirect('cotizaciones');
            return;
        }

    // 1. Recoger los datos principales de la cotización
        $dataCotizacion = [
            'id_cotizacion' => $id_cotizacion,
            'id_cliente' => $_POST['id_cliente'] ?? null,
            'id_vehiculo' => $_POST['id_vehiculo'] ?? null,
            'id_empleado' => $_POST['id_empleado'] ?? null,
            'subtotal' => $_POST['subtotal'] ?? 0.0,
            'impuestos' => $_POST['iva'] ?? 0.0,
            'descuento' => $_POST['descuento'] ?? 0.0,
            'total' => $_POST['total'] ?? 0.0,
            'estado' => $_POST['estado'] ?? 'Borrador'
        ];
    
    // 2. Actualizar el registro principal en la tabla 'cotizaciones'
        Cotizacion::update($dataCotizacion);

    // 3. Limpiar los servicios antiguos asociados a esta cotización
        Cotizacion::limpiarServicios($id_cotizacion);

    // 4. Añadir los nuevos servicios (si los hay)
        if (isset($_POST['servicios']) && is_array($_POST['servicios'])) {
            foreach ($_POST['servicios'] as $idServicio => $datosServicio) {
                $idEmpleado = $datosServicio['empleado'];
                $precio = $datosServicio['precio'];
                Cotizacion::addServicioToCotizacion($id_cotizacion, $idServicio, $idEmpleado, $precio);
            }
        }
    
        $_SESSION['flash_success'] = 'Cotización actualizada con éxito.';
        $this->redirect('cotizaciones');
    }

    public function store() {
        if (session_status() === PHP_SESSION_NONE) session_start();
    
    // 1. Recoger los datos principales del formulario
        $dataCotizacion = [
            'id_cliente' => $_POST['id_cliente'] ?? null,
            'id_vehiculo' => $_POST['id_vehiculo'] ?? null,
            'id_empleado' => $_POST['id_empleado'] ?? null,
            'subtotal' => $_POST['subtotal'] ?? 0.0,
            'impuestos' => $_POST['iva'] ?? 0.0,
            'descuento' => $_POST['descuento'] ?? 0.0,
            'total' => $_POST['total'] ?? 0.0,
            'estado' => 'Borrador' // El estado inicial de toda cotización
        ];
    
    // 2. Crear la cotización principal y obtener su nuevo ID
        $nuevaCotizacionId = Cotizacion::create($dataCotizacion);

    // 3. Si se creó, guardar cada servicio asociado
        if ($nuevaCotizacionId && isset($_POST['servicios']) && is_array($_POST['servicios'])) {
            foreach ($_POST['servicios'] as $idServicio => $datosServicio) {
                $idEmpleado = $datosServicio['empleado'];
                $precio = $datosServicio['precio'];
                Cotizacion::addServicioToCotizacion($nuevaCotizacionId, $idServicio, $idEmpleado, $precio);
            }
        }
    
    // 4. Redirigir con un mensaje de éxito
        if ($nuevaCotizacionId) {
            $_SESSION['flash_success'] = 'Cotización creada con éxito.';
            $this->redirect('cotizaciones');
        } else {
            $_SESSION['flash_error'] = 'Hubo un error al guardar la cotización.';
            $this->redirect('cotizaciones/crear');
        }
    }
    
    public function generarVenta($id_cotizacion) {
        if (session_status() === PHP_SESSION_NONE) session_start();

    // 1. Lee todos los datos de la cotización
        $datosCotizacion = Cotizacion::findWithDetails($id_cotizacion);
        if (!$datosCotizacion || empty($datosCotizacion['cotizacion'])) {
            $_SESSION['flash_error'] = 'Cotización no encontrada.';
            $this->redirect('cotizaciones');
            return;
        }
    
        $cotizacion = $datosCotizacion['cotizacion'];

    // ✅ Se crea el array $dataVenta con las claves CORRECTAS que espera Venta::create()
        $dataVenta = [
            'id_cliente' => $cotizacion['id_cliente'],
            'id_vehiculo' => $cotizacion['id_vehiculo'],
            'id_empleado' => $cotizacion['id_empleado'],
            'id_tipo_venta' => 1, // Asumimos ID 1 = Contado. Revisa tu tabla tipo_venta.
            'subtotal' => $cotizacion['subtotal'],
            'impuestos' => $cotizacion['impuestos'],
            'descuento' => $cotizacion['descuento'],
            'total' => $cotizacion['total'],
            'id_estado' => 2, // Asumimos ID 2 = Completada. Revisa tu tabla estado_servicio.
            'fecha_venta' => date('Y-m-d H:i:s')
        ];

    // 3. Crea la nueva venta
        $nuevaVentaId = Venta::create($dataVenta);

    // 4. Copia los servicios de la cotización a la nueva venta
        if ($nuevaVentaId && !empty($datosCotizacion['servicios'])) {
            foreach ($datosCotizacion['servicios'] as $servicio) {
                Venta::addServicioToVenta($nuevaVentaId, $servicio['id_servicio'], $servicio['id_empleado'], $servicio['precio_unitario']);
            }
        }

    // 5. Actualiza el estado de la cotización
        if ($nuevaVentaId) {
            Cotizacion::updateStatus($id_cotizacion, 'Facturada');
            $this->redirect('ventas/pdf/' . $nuevaVentaId);
        } else {
            $_SESSION['flash_error'] = 'Hubo un error al generar la factura.';
            $this->redirect('cotizaciones');
        }
    }
}