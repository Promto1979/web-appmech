<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Cliente.php';

class ClientesController extends BaseController {

    public function index() {
        $clientes = Cliente::all();
    
        // El método render se encarga de todo:
        // 1. Carga la vista 'clientes/index'.
        // 2. Le pasa los datos.
        // 3. Envuelve todo en el layout 'dashboard'.
        $this->render('clientes/index', [
            'clientes' => $clientes,
            'titulo' => 'Gestión de Clientes'
        ]);
    }

    /**
     * Muestra el formulario para crear un nuevo cliente.
     */
   public function create() {
    // El método render se encarga de envolver la vista 'clientes/crear'
    // dentro del layout 'dashboard'.
        $this->render('clientes/crear', [
            'titulo' => 'Crear Nuevo Cliente'
        ]);
    }

    /**
     * Guarda un nuevo cliente en la base de datos. (Create)
     */
    public function store(): void {
        // ✅ MEJORA: Se filtran los datos esperados en lugar de pasar todo $_POST.
        $datos = [
            'nombre' => $_POST['nombre'] ?? '',
            'apellido' => $_POST['apellido'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telefono' => $_POST['telefono'] ?? ''
        ];
        Cliente::guardar($datos);
        $this->redirect('clientes');
    }

    /**
     * Muestra el formulario para editar un cliente existente.
     * @param int $id El ID del cliente a editar.
     */
    public function edit(int $id): void {
        // ✅ MEJORA: El ID viene como parámetro, no de $_GET.
        $cliente = Cliente::buscarPorId($id);
        if ($cliente) {
            require __DIR__ . '/../views/clientes/editar.php';
        } else {
            // Manejar el caso de que el cliente no exista
            http_response_code(404);
            echo "<h1>404 - Cliente no encontrado</h1>";
        }
    }

    /**
     * Actualiza un cliente existente en la base de datos. (Update)
     */
    public function update(): void {
        // ✅ MEJORA: Se filtran los datos esperados.
        $datos = [
            'id' => $_POST['id'] ?? 0,
            'nombre' => $_POST['nombre'] ?? '',
            'apellido' => $_POST['apellido'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telefono' => $_POST['telefono'] ?? ''
        ];
        Cliente::actualizar($datos);
        $this->redirect('clientes');
    }

    /**
     * Elimina un cliente de la base de datos. (Delete)
     */
    public function destroy(int $id): void {
        // ✅ MEJORA: El ID viene como parámetro.
        Cliente::eliminar($id);
        $this->redirect('clientes');
    }
}
