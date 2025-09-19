<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Venta.php'; // y otros modelos que necesites

class DashboardController extends BaseController {

    public function index(): void {
        if (!isset($_SESSION['id_usuario'])) {
            $this->redirect('login');
        }
        
        // Obtenemos los datos para las tarjetas
        $resumenHoy = Venta::getResumenHoy();
        // $citasHoy = Cita::getHoy(); // (Ejemplo)
        // $actividadReciente = Actividad::getReciente(); // (Ejemplo)

        $datos = [
            'titulo' => 'Panel Principal',
            'nombre_usuario' => $_SESSION['nombre_completo'] ?? 'Usuario',
            'ventas_hoy' => $resumenHoy['total_ventas'] ?? 0,
            'ingresos_hoy' => $resumenHoy['ingresos_hoy'] ?? 0,
            // 'citas' => $citasHoy
        ];

        $this->render('dashboard/index', $datos);
    }
}