<?php
// Aseguramos que BASE_URL esté disponible
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../../../config/config.php';
}

// Leemos las variables pasadas por el controlador
$error = $error ?? '';
$success = $success ?? '';
$correoGuardado = $correoGuardado ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Inicio de sesión - Mechanix</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>public/assets/images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #0d6efd; }
        .login-logo { max-width: 150px; height: auto; }
    </style>
</head>
<body class="bg-primary">
    <main>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-5">

                    <div class="card shadow-lg border-0 rounded-lg">
                        <div class="text-center mb-4">
                            <img src="<?= BASE_URL ?>public/assets/images/logo.PNG" alt="Logo Mechanix" class="login-logo">
                        </div>
                        
                        <div class="card-header text-center">
                            <h3 class="font-weight-light my-4">Inicio de Sesión</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= BASE_URL ?>login">
                                <div class="mb-3">
                                    <label class="small mb-1" for="inputEmail">Correo</label>
                                    <input class="form-control py-2"
                                           id="inputEmail"
                                           name="correo"
                                           type="email"
                                           placeholder="Ingrese su correo"
                                           value="<?= htmlspecialchars($correoGuardado) ?>"
                                           required>
                                </div>
                                <div class="mb-3">
                                    <label class="small mb-1" for="inputPassword">Contraseña</label>
                                    <input class="form-control py-2"
                                           id="inputPassword"
                                           name="password"
                                           type="password"
                                           placeholder="Contraseña"
                                           required>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input"
                                           id="inputRemember"
                                           type="checkbox"
                                           name="recordar"
                                           <?= !empty($correoGuardado) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="inputRemember">Recordar correo</label>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                    <a class="small" href="<?= BASE_URL ?>recuperar">¿Olvidaste tu contraseña?</a>
                                    <button class="btn btn-light text-primary fw-bold" type="submit">Ingresar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-3 bg-light fixed-bottom">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; www.mechanix.co</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <?php if (!empty($error)): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: <?= json_encode($error) ?>,
        });
    </script>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: <?= json_encode($success) ?>,
        });
    </script>
    <?php endif; ?>
</body>
</html>