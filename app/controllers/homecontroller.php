<?php

class HomeController extends BaseController {
    public function index() {
        $mensaje = "Bienvenido al sistema MVC";
        $this->render('home/index', ['mensaje' => $mensaje]);
    }
}
