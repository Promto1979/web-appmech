<?php

// Cargar configuración y autoload
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../core/Router.php';

// Detectar la ruta solicitada
$ruta = $_GET['ruta'] ?? 'home';

// Rutas públicas que no requieren login
$rutasPublicas = ['login', 'recuperar', 'reset_password'];

// Si no está logueado y la ruta no es pública → enviar a login
if (!isset($_SESSION['id_usuario']) && !in_array($ruta, $rutasPublicas)) {
    $ruta = 'login';
}

// Enrutamiento
switch ($ruta) {

    /* ================================
       🔐 AUTENTICACIÓN
    ================================= */
    case 'login':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->procesarLogin(); // cuando envía el formulario
        } else {
            $controller->login(); // cuando entra a la página
        }
        break;

    case 'logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'recuperar': // Vista recuperar contraseña
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->procesarRecuperar();
        } else {
            $controller->mostrarRecuperar();
        }
        break;

    case 'reset_password': // Vista para restablecer la contraseña
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->procesarReset();
        } else {
            $controller->mostrarReset();
        }
        break;

    /* ================================
       🏠 HOME / DASHBOARD
    ================================= */
    case 'home':
        require_once __DIR__ . '/../dashboard/index.php';
        break;


    /* ================================
       📌 MÓDULOS
    ================================= */
    case 'clientes':
        require_once __DIR__ . '/../app/controllers/ClientesController.php';
        $controller = new ClientesController();
        $controller->index();
        break;

    case 'empleados':
        require_once __DIR__ . '/../app/controllers/EmpleadosController.php';
        $controller = new EmpleadosController();
        $controller->index();
        break;

    case 'ventas':
        require_once __DIR__ . '/../app/controllers/VentasController.php';
        $controller = new VentasController();
        $controller->index();
        break;

    case 'servicios':
        require_once __DIR__ . '/../app/controllers/ServiciosController.php';
        $controller = new ServiciosController();
        
        $accion = $_GET['accion'] ?? 'index';
        $id = $_GET['id'] ?? null;
        
        if ($accion === 'crear') {
            $controller->crear();
        } elseif ($accion === 'editar' && $id) {
            $controller->editar($id);
        } elseif ($accion === 'eliminar' && $id) {
            $controller->eliminar($id);
        } else {
            $controller->index();
        }
        break;
        
        
        

    /* ================================
       ❌ ERROR 404
    ================================= */
    default:
        http_response_code(404);
        echo "Ruta no encontrada";
        break;
}
