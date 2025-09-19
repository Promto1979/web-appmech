<?php
// core/BaseController.php

class BaseController {

    /**
     * Renderiza una vista. Si el layout es 'none', carga la vista directamente.
     * Si no, carga la vista dentro del layout del dashboard.
     */
    protected function render(string $view, array $data = [], string $layout = 'dashboard'): void
    {
        extract($data);

        // ✅ ESTA ES LA LÓGICA QUE FALTA
        // Si el layout es 'none', solo cargamos la vista y terminamos.
        if ($layout === 'none') {
            require_once __DIR__ . "/../app/views/{$view}.php";
            return;
        }

        // Para cualquier otro layout, usamos el sistema de buffer
        ob_start();
        require_once __DIR__ . "/../app/views/{$view}.php";
        $contenido = ob_get_clean();
        require_once __DIR__ . "/../app/views/layouts/{$layout}.php";
    }

    /**
     * Redirige a una nueva ruta usando URLs amigables.
     */
    protected function redirect(string $ruta): void 
    {
        header("Location: ". BASE_URL . $ruta);
        exit;
    }
}