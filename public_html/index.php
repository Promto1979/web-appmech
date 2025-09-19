<?php
// Iniciar sesión es lo primero que se debe hacer.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =================================================================
// CONFIGURACIÓN DE ERRORES (PARA DESARROLLO)
// =================================================================
// En producción, cambia '1' por '0' para ocultar los errores al usuario.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// =================================================================
// ARCHIVOS PRINCIPALES
// =================================================================
// Sube un nivel desde la carpeta actual (public_html) para encontrar los archivos privados.
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Router.php';

$router = new Router();

// =================================================================
// MAPA DE RUTAS DE LA APLICACIÓN
// =================================================================

// -- Páginas Públicas --
$router->add('GET', '/', ['controller' => 'PagesController', 'method' => 'home', 'auth' => false]);
$router->add('GET', '/about', ['controller' => 'PagesController', 'method' => 'about', 'auth' => false]);
$router->add('GET', '/contact', ['controller' => 'PagesController', 'method' => 'contact', 'auth' => false]);
$router->add('POST', '/contact', ['controller' => 'PagesController', 'method' => 'processContact', 'auth' => false]);
$router->add('GET', '/services', ['controller' => 'PagesController', 'method' => 'services', 'auth' => false]);

// -- Autenticación --
$router->add('GET', '/login', ['controller' => 'AuthController', 'method' => 'showLogin', 'auth' => false]);
$router->add('POST', '/login', ['controller' => 'AuthController', 'method' => 'processLogin', 'auth' => false]);
$router->add('GET', '/logout', ['controller' => 'AuthController', 'method' => 'logout', 'auth' => true]);

// -- Recuperar Contraseña --
$router->add('GET', '/recuperar', ['controller' => 'AuthController', 'method' => 'showRecuperar', 'auth' => false]);
$router->add('POST', '/recuperar', ['controller' => 'AuthController', 'method' => 'processRecuperar', 'auth' => false]);

// -- Dashboard --
$router->add('GET', '/panel', ['controller' => 'DashboardController', 'method' => 'index', 'auth' => true]);

// -- Módulos CRUD Completos --
$router->add('GET', '/clientes', ['controller' => 'ClientesController', 'method' => 'index', 'auth' => true]);
$router->add('GET', '/clientes/crear', ['controller' => 'ClientesController', 'method' => 'create', 'auth' => true]);
$router->add('POST', '/clientes/guardar', ['controller' => 'ClientesController', 'method' => 'store', 'auth' => true]);
$router->add('GET', '/clientes/editar/{id}', ['controller' => 'ClientesController', 'method' => 'edit', 'auth' => true]);
$router->add('POST', '/clientes/actualizar', ['controller' => 'ClientesController', 'method' => 'update', 'auth' => true]);
$router->add('GET', '/clientes/eliminar/{id}', ['controller' => 'ClientesController', 'method' => 'destroy', 'auth' => true]);

$router->add('GET', '/empleados', ['controller' => 'EmpleadosController', 'method' => 'index', 'auth' => true]);
$router->add('GET', '/empleados/crear', ['controller' => 'EmpleadosController', 'method' => 'create', 'auth' => true]);
$router->add('POST', '/empleados/guardar', ['controller' => 'EmpleadosController', 'method' => 'store', 'auth' => true]);
$router->add('GET', '/empleados/editar/{id}', ['controller' => 'EmpleadosController', 'method' => 'edit', 'auth' => true]);
$router->add('POST', '/empleados/actualizar', ['controller' => 'EmpleadosController', 'method' => 'update', 'auth' => true]);
$router->add('GET', '/empleados/eliminar/{id}', ['controller' => 'EmpleadosController', 'method' => 'destroy', 'auth' => true]);

$router->add('GET', '/proveedores', ['controller' => 'ProveedoresController', 'method' => 'index', 'auth' => true]);
$router->add('GET', '/proveedores/crear', ['controller' => 'ProveedoresController', 'method' => 'create', 'auth' => true]);
$router->add('POST', '/proveedores/guardar', ['controller' => 'ProveedoresController', 'method' => 'store', 'auth' => true]);
$router->add('GET', '/proveedores/editar/{id}', ['controller' => 'ProveedoresController', 'method' => 'edit', 'auth' => true]);
$router->add('POST', '/proveedores/actualizar', ['controller' => 'ProveedoresController', 'method' => 'update', 'auth' => true]);
$router->add('GET', '/proveedores/eliminar/{id}', ['controller' => 'ProveedoresController', 'method' => 'destroy', 'auth' => true]);

$router->add('GET', '/vehiculos', ['controller' => 'VehiculosController', 'method' => 'index', 'auth' => true]);
$router->add('GET', '/vehiculos/crear', ['controller' => 'VehiculosController', 'method' => 'create', 'auth' => true]);
$router->add('POST', '/vehiculos/guardar', ['controller' => 'VehiculosController', 'method' => 'store', 'auth' => true]);
$router->add('GET', '/vehiculos/editar/{id}', ['controller' => 'VehiculosController', 'method' => 'edit', 'auth' => true]);
$router->add('POST', '/vehiculos/actualizar', ['controller' => 'VehiculosController', 'method' => 'update', 'auth' => true]);
$router->add('GET', '/vehiculos/eliminar/{id}', ['controller' => 'VehiculosController', 'method' => 'destroy', 'auth' => true]);

// Módulo de Servicios
$router->add('GET', '/servicios', ['controller' => 'ServiciosController', 'method' => 'index', 'auth' => true]);
$router->add('GET', '/servicios/crear', ['controller' => 'ServiciosController', 'method' => 'create', 'auth' => true]);
$router->add('POST', '/servicios/guardar', ['controller' => 'ServiciosController', 'method' => 'store', 'auth' => true]);
$router->add('GET', '/servicios/editar/{id}', ['controller' => 'ServiciosController', 'method' => 'edit', 'auth' => true]);
$router->add('POST', '/servicios/actualizar', ['controller' => 'ServiciosController', 'method' => 'update', 'auth' => true]);
$router->add('GET', '/servicios/eliminar/{id}', ['controller' => 'ServiciosController', 'method' => 'destroy', 'auth' => true]);

$router->add('GET', '/ventas', ['controller' => 'VentasController', 'method' => 'index', 'auth' => true]);
$router->add('GET', '/ventas/crear', ['controller' => 'VentasController', 'method' => 'create', 'auth' => true]);
$router->add('POST', '/ventas/guardar', ['controller' => 'VentasController', 'method' => 'store', 'auth' => true]);

// -- Módulos de Analítica --
$router->add('GET', '/graficas', ['controller' => 'GraficasController', 'method' => 'index', 'auth' => true]);
$router->add('GET', '/informes', ['controller' => 'InformesController', 'method' => 'index', 'auth' => true]);
$router->add('POST', '/informes/ventas-html', ['controller' => 'InformesController', 'method' => 'ventasHTML', 'auth' => true]);
$router->add('POST', '/informes/ventas-pdf', ['controller' => 'InformesController', 'method' => 'ventasPDF', 'auth' => true]);
$router->add('POST', '/informes/ventas-excel', ['controller' => 'InformesController', 'method' => 'ventasExcel', 'auth' => true]);

// =================================================================
// RESOLVER LA RUTA ACTUAL
// =================================================================
try {
    $rutaActual = strtok($_SERVER['REQUEST_URI'], '?') ?? '/';
    $metodoHttp = $_SERVER['REQUEST_METHOD'];
    $router->dispatch($rutaActual, $metodoHttp);

} catch (Throwable $e) {
    http_response_code(500);
    echo "<h1>❌ Error Interno del Servidor</h1>";
    echo "<p><strong>Mensaje:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Archivo:</strong> " . htmlspecialchars($e->getFile()) . "</p>";
    echo "<p><strong>Línea:</strong> " . htmlspecialchars($e->getLine()) . "</p>";
}