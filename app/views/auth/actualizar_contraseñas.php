<?php
require_once("conexion.php");

$pdo = Conexion::Conectar();
$mensaje = "";
$mostrar_formulario = false;

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND expira_en > NOW()");
    $stmt->execute([$token]);

    if ($stmt->rowCount() > 0) {
        $mostrar_formulario = true;
        $fila = $stmt->fetch();
        $email = $fila['email'];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $password = $_POST['password'];
            $confirmar = $_POST['confirmar'];

            if ($password === $confirmar) {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $pdo->prepare("UPDATE usuarios SET password = ? WHERE email = ?")
                    ->execute([$hash, $email]);

                $pdo->prepare("DELETE FROM password_resets WHERE email = ?")
                    ->execute([$email]);

                $mensaje = "✅ Tu contraseña ha sido actualizada correctamente.";
                $mostrar_formulario = false;
            } else {
                $mensaje = "❌ Las contraseñas no coinciden.";
            }
        }
    } else {
        $mensaje = "❌ El token es inválido o ha expirado.";
    }
} else {
    $mensaje = "❌ Token no proporcionado.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<div class="container mt-5 flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Restablecer Contraseña</h5>
                </div>
                <div class="card-body">
                    <?php if ($mensaje): ?>
                        <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
                    <?php endif; ?>

                    <?php if ($mostrar_formulario): ?>
                        <form method="post">
                            <div class="mb-3">
                                <label for="password" class="form-label">Nueva contraseña</label>
                                <input type="password" name="password" class="form-control" id="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirmar" class="form-label">Confirmar contraseña</label>
                                <input type="password" name="confirmar" class="form-control" id="confirmar" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">Actualizar contraseña</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="text-center mt-3">
                            <a href="login.php">Volver al inicio de sesión</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pie de página -->
<div id="layoutAuthentication_footer">
    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">&copy; www.mechanix.co</div>
                <div>
                    <a href="#">Política de Privacidad</a>
                    &middot;
                    <a href="#">Términos &amp; Condiciones</a>
                </div>
            </div>
        </div>
    </footer>
</div>

</body>
</html>
