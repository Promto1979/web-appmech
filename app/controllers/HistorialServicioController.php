<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/HistorialServicio.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Vehiculo.php';
require_once __DIR__ . '/../models/MaestroServicio.php';

class HistorialServiciosController extends BaseController
{
    public function index()
    {
        $historiales = HistorialServicio::all();
        $this->render('historial_servicios/index', [
            'historiales' => $historiales,
            'titulo' => 'Historial de Servicios'
        ]);
    }

    public function create()
    {
        // Para cargar selects en el formulario
        $clientes = Cliente::all();
        $vehiculos = Vehiculo::all();
        $servicios = MaestroServicio::all();

        $this->render('historial_servicios/crear', [
            'clientes' => $clientes,
            'vehiculos' => $vehiculos,
            'servicios' => $servicios,
            'titulo' => 'Registrar Servicio'
        ]);
    }

    public function store()
    {
        $data = [
            'id_cliente'  => $_POST['id_cliente'] ?? null,
            'id_vehiculo' => $_POST['id_vehiculo'] ?? null,
            'id_servicio' => $_POST['id_servicio'] ?? null,
            'fecha'       => $_POST['fecha'] ?? date('Y-m-d'),
            'descripcion' => $_POST['descripcion'] ?? '',
            'costo'       => $_POST['costo'] ?? 0,
            'estado'      => $_POST['estado'] ?? 'Pendiente'
        ];

        HistorialServicio::create($data);
        $this->redirect('historial-servicios');
    }

    public function edit($id)
    {
        $historial = HistorialServicio::find($id);
        $clientes = Cliente::all();
        $vehiculos = Vehiculo::all();
        $servicios = MaestroServicio::all();

        $this->render('historial_servicios/editar', [
            'historial' => $historial,
            'clientes' => $clientes,
            'vehiculos' => $vehiculos,
            'servicios' => $servicios,
            'titulo' => 'Editar Servicio'
        ]);
    }

    public function update()
    {
        $data = [
            'id_historial' => $_POST['id_historial'] ?? 0,
            'id_cliente'   => $_POST['id_cliente'] ?? null,
            'id_vehiculo'  => $_POST['id_vehiculo'] ?? null,
            'id_servicio'  => $_POST['id_servicio'] ?? null,
            'fecha'        => $_POST['fecha'] ?? date('Y-m-d'),
            'descripcion'  => $_POST['descripcion'] ?? '',
            'costo'        => $_POST['costo'] ?? 0,
            'estado'       => $_POST['estado'] ?? 'Pendiente'
        ];

        HistorialServicio::update($data);
        $this->redirect('historial-servicios');
    }

    public function destroy($id)
    {
        HistorialServicio::destroy($id);
        $this->redirect('historial-servicios');
    }
}
