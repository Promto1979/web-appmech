<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-primary"><!-- 🔹 Fondo azul -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header">
                        <h3 class="text-center my-2">Recuperar contraseña</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="index.php?ruta=auth&accion=procesarRecuperar">
                            <div class="mb-3">
                                <label for="correo" class="form-label">Ingrese su correo</label>
                                <input type="email" name="correo" id="correo" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Enviar enlace</button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="../../views/auth/login.php">Volver al inicio de sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>