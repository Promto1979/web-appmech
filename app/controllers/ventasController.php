<?php

class VentasController extends BaseController {
    public function index() {
        require_once "../app/models/Venta.php";
        $ventaModel = new Venta();
        $ventas = $ventaModel->obtenerVentas();
        $this->render('ventas/index', ['ventas' => $ventas]);
    }
}
