<?php
class Router
{
    protected $routes = [];

    public function add(string $method, string $path, array $handler): void
    {
        $this->routes[strtoupper($method)][$path] = $handler;
    }

    public function dispatch(string $path, string $method): void
    {
        $method = strtoupper($method);

        if (!isset($this->routes[$method])) {
            throw new Exception("No hay rutas definidas para el método {$method}");
        }

        foreach ($this->routes[$method] as $routePath => $handler) {
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_]+)', $routePath);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                if (!empty($handler['auth']) && !isset($_SESSION['id_usuario'])) {
                    header('Location: ' . BASE_URL . 'login');
                    exit;
                }

                $controllerName = $handler['controller'];
                $methodName = $handler['method'];
                $controllerFile = __DIR__ . "/../app/controllers/{$controllerName}.php";

                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controller = new $controllerName();
                    call_user_func_array([$controller, $methodName], $params);
                    return;
                } else {
                    throw new Exception("El archivo del controlador '{$controllerName}' no fue encontrado.");
                }
            }
        } // <-- ESTA LLAVE QUE CIERRA EL 'foreach' PROBABLEMENTE FALTABA O ESTABA MAL COLOCADA

        // Esta línea ahora está correctamente dentro del método dispatch.
        throw new Exception("No hay una ruta definida para {$method} {$path}");
    }
}