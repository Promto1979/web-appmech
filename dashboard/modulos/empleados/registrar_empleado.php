<?php
ob_start(); // Inicia el buffer de salida
require_once __DIR__ . '/../../../config/config.php';
require_once(__DIR__ . "/../../../conexion.php");
$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombres = trim($_POST["nombre"]);
    $apellidos = trim($_POST["apellido"]);
    $correo = trim($_POST["correo"]);
    $telefono = trim($_POST["telefono"]);
    $password = trim($_POST["password"]);
    $confirmar = trim($_POST["confirmar"]);
    $rol = trim($_POST["rol"] ?? 'usuario');

    if ($password === $confirmar) {
        $pdo = Conexion::Conectar();

        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);

        if ($stmt->rowCount() > 0) {
            $mensaje = "❌ El correo ya está registrado.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $pdo->prepare("INSERT INTO usuarios (correo, contraseña, rol) VALUES (?, ?, ?)");
            $stmt->execute([$correo, $hash, $rol]);

            $id_usuario = $pdo->lastInsertId(); // ← Aquí obtienes el ID generado automáticamente

            // Redirección segura antes de imprimir contenido
            header("Location: ../../public/login.php");
            exit();
        }
    } else {
        $mensaje = "❌ Las contraseñas no coinciden.";
    }
}
?>

<!-- Aquí comienza codigo HTML -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Registrar Usuario - Mechanix</title>
    <link href="../../../css/styles.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container mt-4">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header"><h3 class="text-center font-weight-light my-4">Registrar Usuarios</h3></div>
                                <div class="card-body">
                                    <form method="POST">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input name="nombre" class="form-control" id="inputFirstName" type="text" placeholder="Nombres" required />
                                                    <label for="inputFirstName">Nombres</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input name="apellido" class="form-control" id="inputLastName" type="text" placeholder="Apellidos" required />
                                                    <label for="inputLastName">Apellidos</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <input name="correo" class="form-control" id="inputEmail" type="email" placeholder="Correo electrónico" required />
                                            <label for="inputEmail">Correo electrónico</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <input name="confirmar_correo" class="form-control" id="inputConfirmEmail" type="email" placeholder="Confirmar correo" required />
                                            <label for="inputConfirmEmail">Confirmar Correo</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <input name="telefono" class="form-control" id="inputTelefono" type="text" placeholder="Teléfono" required />
                                            <label for="inputTelefono">Teléfono</label>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input name="password" class="form-control" id="inputPassword" type="password" placeholder="Contraseña" required />
                                                    <label for="inputPassword">Contraseña</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input name="confirmar" class="form-control" id="inputPasswordConfirm" type="password" placeholder="Confirmar contraseña" required />
                                                    <label for="inputPasswordConfirm">Confirmar Contraseña</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <select name="rol" class="form-select" required>
                                                <option value="">Selecciona un rol</option>
                                                <option value="usuario">Usuario</option>
                                                <option value="admin">Administrador</option>
                                            </select>
                                            <label for="rol">Rol</label>
                                        </div>

                                        <div class="d-grid mt-3">
                                            <button type="submit" class="btn btn-primary">Crear Nuevo Usuario</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <?php if ($mensaje): ?>
                                <script>
                                    Swal.fire({
                                        title: 'Resultado del registro',
                                        text: "<?= $mensaje ?>",
                                        icon: "<?= str_contains($mensaje, '✅') ? 'success' : 'error' ?>",
                                        confirmButtonColor: '#3085d6'
                                    });
                                </script>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <div id="layoutAuthentication_footer">
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">&copy; Mechanix 2025</div>
                        <div>
                            <a href="#">Política de Privacidad</a>
                            &middot;
                            <a href="#">Términos & Condiciones</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

