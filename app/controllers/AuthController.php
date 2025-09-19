<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../../conexion.php';
// config.php se carga desde el index.php principal.

// Cargar el autoloader de Composer para PHPMailer
require_once __DIR__ . '/../../vendor/autoload.php';

class AuthController extends BaseController {

    /**
     * Muestra la página/formulario de login.
     */
    public function showLogin(): void
    {
        // Pasa a la vista la cookie del correo recordado, si existe.
        $this->render('auth/login', [
            'correoGuardado' => $_COOKIE['correo_guardado'] ?? ''
        ], 'none'); // Usamos 'none' para que no use el layout del dashboard.
    }

    /**
     * Procesa los datos del formulario de login.
     */
    public function processLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $correo = trim($_POST['correo'] ?? '');
        $password = trim($_POST['password'] ?? '');

        try {
            $conn = Conexion::Conectar();
            $sql = "SELECT u.id_usuario, u.correo, u.contraseña, u.rol, 
                       e.nombre_empleado, e.apellido_empleado
                FROM usuarios u
                LEFT JOIN empleados e ON u.id_usuario = e.id_usuario
                WHERE u.correo = :correo";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario || !password_verify($password, $usuario['contraseña'])) {
            $_SESSION['flash_error'] = 'Correo o contraseña incorrectos.';
            $this->redirect('login');
            return;
        }

        session_regenerate_id(true);

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['rol'] = $usuario['rol'] ?? 'usuario';
        $_SESSION['nombre_completo'] = ($usuario['nombre_empleado'] ?? 'Usuario') . ' ' . ($usuario['apellido_empleado'] ?? '');
        
        $this->redirect('panel');

    } catch (PDOException $e) {
        error_log("Error de BD en login: " . $e->getMessage());
        $_SESSION['flash_error'] = 'Ocurrió un error inesperado.';
        $this.redirect('login');
    }
}
    /**
     * Cierra la sesión del usuario.
     */
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_unset();
        session_destroy();
        $this->redirect('login');
    }

    /**
     * Muestra la página/formulario para recuperar contraseña.
     */
    public function showRecuperar(): void
    {
        $this->render('auth/recuperar', [], 'none');
    }

    /**
     * Procesa la solicitud de recuperación de contraseña.
     */
    public function processRecuperar(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $correo = trim($_POST['correo'] ?? '');
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Debe ingresar un correo válido.';
            $this->redirect('recuperar');
            return;
        }

        try {
            $conn = Conexion::Conectar();
            $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = :correo");
            $stmt->execute([':correo' => $correo]);

            if ($stmt->rowCount() !== 1) {
                $_SESSION['flash_success'] = 'Si el correo está registrado, recibirás instrucciones.';
                $this->redirect('login');
                return;
            }
            
            $token = bin2hex(random_bytes(32));
            $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $up = $conn->prepare("UPDATE usuarios SET token_reset = :token, expira_reset = :expira WHERE correo = :correo");
            $up->execute([':token' => $token, ':expira' => $expira, ':correo' => $correo]);

            $link = BASE_URL . "reset-password/{$token}";

            $mail = new PHPMailer(true);
            
            $mail->isSMTP();
            $mail->Host = $_ENV['SMTP_HOST'];
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['SMTP_USER'];
            $mail->Password = $_ENV['SMTP_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $_ENV['SMTP_PORT'];
            $mail->CharSet = 'UTF-8';

            $mail->setFrom($_ENV['SMTP_USER'], 'Soporte Mechanix');
            $mail->addAddress($correo);

            $mail->isHTML(true);
            $mail->Subject = "Recuperación de contraseña";
            $mail->Body = "<h3>Recuperación de contraseña</h3><p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p><p><a href='{$link}'>Restablecer Contraseña</a></p><p>Este enlace expira en 1 hora.</p>";

            $mail->send();
            $_SESSION['flash_success'] = 'Si el correo está registrado, recibirás instrucciones.';
            $this->redirect('login');

        } catch (Exception $e) {
            error_log("Error al enviar correo de recuperación: " . $e->getMessage());
            $_SESSION['flash_error'] = 'No se pudo enviar el correo. Intenta más tarde.';
            $this->redirect('recuperar');
        }
    }
}// <-- O la llave que faltaba era esta, la que cierra toda la clase.