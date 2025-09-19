<?php
// app/controllers/ApiController.php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Empleado.php';
require_once __DIR__ . '/../models/Vehiculo.php'; // Se incluye el modelo Vehiculo

class ApiController extends BaseController {

    /**
     * Busca y devuelve en formato JSON los empleados
     * que están asignados a un servicio específico.
     */
    public function getEmpleadosPorServicio($id_servicio) {
        $empleados = Empleado::findByServicio($id_servicio);
        
        header('Content-Type: application/json');
        echo json_encode($empleados);
        exit;
    }

    /**
     * ✅ MÉTODO NECESARIO
     * Busca y devuelve en formato JSON los vehículos
     * que pertenecen a un cliente específico.
     */
    public function getVehiculosPorCliente($id_cliente) {
        $vehiculos = Vehiculo::findByClienteId($id_cliente);

        header('Content-Type: application/json');
        echo json_encode($vehiculos);
        exit;
    }
}