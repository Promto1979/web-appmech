<?php
// Recuperar cookie si existe
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$correoGuardado = $_COOKIE['correo_guardado'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>Inicio de sesión - Mechanix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-primary">
    <main class="pb-5"><!-- 🔹 Agrego padding-bottom para no tapar contenido con el footer -->
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card shadow-lg border-0 rounded-lg mt-5">
                        <div class="card-header text-center">
                            <!-- ✅ Logo de la empresa -->
                            <img src="../../public/assets/images/logo.png" alt="Logo Mechanix" width="120" class="mb-3">
                            <h3 class="font-weight-light my-4">Inicio de Sesión</h3>
                        </div>  
                        <div class="card-body">
                            <!-- 🔹 Importante: El action apunta al controlador -->
                            <form method="POST" action="/proyectomvc_mech/public/index.php?ruta=auth&accion=procesarLogin">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="inputEmail">Correo</label>
                                    <input class="form-control py-2" 
                                        id="inputEmail" 
                                        name="correo" 
                                        type="email"
                                        placeholder="Ingrese su correo" 
                                        value="<?php echo htmlspecialchars($correoGuardado); ?>" 
                                        required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="inputPassword">Contraseña</label>
                                    <input class="form-control py-2" 
                                        id="inputPassword" 
                                        name="password" 
                                        type="password"
                                        placeholder="Contraseña" required>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" 
                                        id="inputRemember" 
                                        type="checkbox" 
                                        name="recordar"
                                        <?php echo !empty($correoGuardado) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="inputRemember">Recordar correo</label>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                <a class="small" href="../../app/views/auth/recuperar.php">
                                    ¿Olvidaste tu contraseña?
                                </a>
                                    <button class="btn btn-light text-primary fw-bold" type="submit">Ingresar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- 🔹 Footer fijo flotante -->
    <footer class="py-3 bg-light fixed-bottom">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; www.mechanix.co</div>
                <div>
                    <a href="#">Política de Privacidad</a>
                    &middot;
                    <a href="#">Términos &amp; Condiciones</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    
    <?php if (!empty($error)) : ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?php echo $error; ?>',
            confirmButtonColor: '#2b85daff'
        });
    </script>
    <?php endif; ?>
</body>
</html>