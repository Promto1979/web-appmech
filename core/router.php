<?php
class Router {
    private $routes = [];

    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }

    public function resolver() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = str_replace('/proyectomvc_mech', '', $path); // Ajusta si tu proyecto está en subcarpeta

        if (isset($this->routes[$method][$path])) {
            list($controllerName, $methodName) = explode('@', $this->routes[$method][$path]);

            $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                $controller = new $controllerName();
                if (method_exists($controller, $methodName)) {
                    return $controller->$methodName();
                }
            }
        }

        http_response_code(404);
        echo "Página no encontrada";
    }
}
