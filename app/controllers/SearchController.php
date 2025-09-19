<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Vehiculo.php';

class SearchController extends BaseController {

    public function index(): void {
        $terminoBusqueda = trim($_GET['q'] ?? '');
        $resultados = [
            'clientes' => [],
            'vehiculos' => []
        ];

        if (!empty($terminoBusqueda)) {
            $resultados['clientes'] = Cliente::search($terminoBusqueda);
            $resultados['vehiculos'] = Vehiculo::search($terminoBusqueda);
        }

        $this->render('search/resultados', [
            'titulo' => 'Resultados de Búsqueda',
            'resultados' => $resultados,
            'terminoBusqueda' => $terminoBusqueda
        ]);
    }
}