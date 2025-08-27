<?php
require_once(__DIR__ . '/../../../conexion.php');

$pdo = Conexion::Conectar();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre_cliente'];
    $correo = $_POST['email_cliente'];
    $telefono = $_POST['telefono_cliente'];

    $sql = "INSERT INTO clientes (nombre_cliente, correo, telefono_cliente) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $correo, $telefono]);

    // Redirige al módulo clientes dentro del dashboard
    header('Location: ../../index.php?modulo=clientes');
    exit();
}
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Agregar Cliente</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="nombre_cliente" class="form-label">Nombre Completo</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="nombre_cliente" id="nombre_cliente" class="form-control" placeholder="Ej: Juan Pérez" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email_cliente" class="form-label">Correo Electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email_cliente" id="email_cliente" class="form-control" placeholder="Ej: juan@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="telefono_cliente" class="form-label">Teléfono</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="text" name="telefono_cliente" id="telefono_cliente" class="form-control" placeholder="Ej: 555-1234567" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="../../index.php?modulo=clientes" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i>Guardar Cliente
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
