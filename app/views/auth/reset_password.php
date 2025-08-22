<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header">
                        <div class="text-center mb-3">
                            <img src="../../../public/assets/images/logo.png" alt="Logo Mechanix"
                                style="max-width: 120px;">
                        </div>
                        <h3 class="text-center my-2">Restablecer contraseña</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="index.php?ruta=reset_password">
                            <!-- Token oculto -->
                            <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">

                            <div class="mb-3">
                                <label for="password" class="form-label">Nueva contraseña</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="confirmar" class="form-label">Confirmar contraseña</label>
                                <input type="password" name="confirmar" id="confirmar" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Restablecer</button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="index.php?ruta=login">Volver al inicio de sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🚀 Validación JS justo antes de cerrar body -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($mensaje)): ?>
        <script>
            Swal.fire({
                icon: '<?= $mensaje['tipo'] ?>',
                title: '<?= $mensaje['tipo'] === 'success' ? 'Éxito' : 'Oops...' ?>',
                text: '<?= $mensaje['texto'] ?>',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                <?php if ($mensaje['tipo'] === 'success'): ?>
                    window.location = "index.php?ruta=login";
                <?php endif; ?>
            });
        </script>
    <?php endif; ?>

</body>

</html>