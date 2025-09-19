<?php
// app/controllers/GraficasController.php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Grafica.php';

class GraficasController extends BaseController {

    public function index() {
        // --- Datos para Gráfrica de Servicios ---
        $serviciosData = Grafica::getServiciosMasPopulares();
        $serviciosLabels = [];
        $serviciosValores = [];
        foreach ($serviciosData as $row) {
            $serviciosLabels[] = $row['nombre_servicio'];
            $serviciosValores[] = $row['cantidad'];
        }

        // --- Datos para Gráfica de Empleados ---
        // ✅ CORRECCIÓN: Se llama al nuevo método para contar servicios por empleado.
        $empleadosData = Grafica::getServiciosPorEmpleado();
        $empleadosLabels = [];
        $empleadosValores = [];
        foreach ($empleadosData as $row) {
            $empleadosLabels[] = $row['nombre_empleado'];
            $empleadosValores[] = $row['cantidad'];
        }
        
        // --- Datos para Gráfica de Vehículos por Cliente ---
        $clientesData = Grafica::getVehiculosPorCliente();
        $clientesLabels = [];
        $clientesValores = [];
        foreach ($clientesData as $row) {
            $clientesLabels[] = $row['nombre_completo'];
            $clientesValores[] = $row['cantidad'];
        }

        // Pasamos todos los datos a la vista
        $this->render('graficas/index', [
            'titulo' => 'Reportes Gráficos',
            'serviciosLabels' => $serviciosLabels,
            'serviciosValores' => $serviciosValores,
            'empleadosLabels' => $empleadosLabels,
            'empleadosValores' => $empleadosValores,
            'clientesLabels' => $clientesLabels,
            'clientesValores' => $clientesValores
        ]);
    }
}