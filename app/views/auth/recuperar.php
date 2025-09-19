<?php
// Aseguramos que BASE_URL esté disponible
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../../../config/config.php';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Recuperar Contraseña - Mechanix</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>public/assets/images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #0d6efd; }
        /* ✅ Estilos para el logo */
        .login-logo {
            max-width: 120px;
            height: auto;
        }
    </style>
</head>
<body class="bg-primary">
    <main>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <div class="card-header text-center py-4">
                            <img src="<?= BASE_URL ?>public/assets/images/logo.PNG" alt="Logo Mechanix" class="login-logo mb-3">
                            <h3 class="font-weight-light">Recuperar Contraseña</h3>
                        </div>
                        <div class="card-body">
                            <div class="small mb-3 text-muted">
                                Ingresa tu dirección de correo y te enviaremos un enlace para restablecer tu contraseña.
                            </div>
                            <form method="POST" action="<?= BASE_URL ?>recuperar">
                                <div class="mb-3">
                                    <label class="small mb-1" for="inputEmail">Correo Electrónico</label>
                                    <input class="form-control py-2" id="inputEmail" name="correo" type="email" placeholder="Ingresa tu correo" required>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                    <a class="small" href="<?= BASE_URL ?>login">Volver a iniciar sesión</a>
                                    <button class="btn btn-primary fw-bold" type="submit">Restablecer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>