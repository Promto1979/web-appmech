<?php
class Router
{
    public function resolver()
    {
        // Detectar parámetros GET
        $ruta   = $_GET['ruta']   ?? 'auth';
        $accion = $_GET['accion'] ?? 'login';

        // Armar nombre del controlador
        $controllerName = ucfirst($ruta) . 'Controller';
        $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerName();

            // Verificar que el método exista
            if (method_exists($controller, $accion)) {
                return $controller->$accion();
            } else {
                http_response_code(404);
                echo "Método <b>$accion</b> no encontrado en $controllerName";
                return;
            }
        }

        http_response_code(404);
        echo "Controlador <b>$controllerName</b> no encontrado";
    }
}

