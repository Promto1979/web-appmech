<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Bitacora.php';

class BitacoraController extends BaseController {
    public function index() {
        $registros = Bitacora::all();
        $this->render('bitacora/index', [
            'titulo' => 'Bitácora de Actividad',
            'registros' => $registros
        ]);
    }
}