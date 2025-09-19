<?php
// Se importan las clases de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Se carga el autoloader de Composer para que PHPMailer funcione
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../core/BaseController.php';

class PagesController extends BaseController {

    // ... (tus métodos home, about, contact, services no cambian)
    public function home(): void {
        $this->render('pages/home', ['titulo' => 'Bienvenido a Mechanix'], 'none');
    }
    public function about(): void {
        $this->render('pages/about', ['titulo' => 'Sobre Nosotros'], 'none');
    }
    public function contact(): void {
        $this->render('pages/contact', ['titulo' => 'Contacto'], 'none');
    }
    public function services(): void {
        $this->render('pages/services', ['titulo' => 'Nuestros Servicios'], 'none');
    }

    /**
     * Procesa los datos enviados desde el formulario de contacto.
     */
    public function processContact(): void 
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $nombre = trim($_POST['nombre'] ?? 'No especificado');
        $correo = trim($_POST['correo'] ?? '');
        $servicio = trim($_POST['servicio'] ?? 'No especificado');
        $mensaje = trim($_POST['mensaje'] ?? '');

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || empty($mensaje)) {
            $_SESSION['flash_error'] = 'Por favor, completa el correo y el mensaje.';
            $this->redirect('contact');
            return;
        }

        // --- LÓGICA PARA ENVIAR CORREO CON PHPMailer ---
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor (lee los datos de tu archivo .env)
            $mail->isSMTP();
            $mail->Host = $_ENV['SMTP_HOST'];
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['SMTP_USER'];
            $mail->Password = $_ENV['SMTP_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $_ENV['SMTP_PORT'];
            $mail->CharSet = 'UTF-8';

            // Destinatarios
            $mail->setFrom($_ENV['SMTP_USER'], 'Sitio Web Mechanix'); // Quién envía
            $mail->addAddress('mechanixtallerauto@gmail.com');      // Quién recibe (tu correo)
            $mail->addReplyTo($correo, $nombre);                     // Para que al responder, le respondas al cliente

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'Nuevo mensaje de contacto: ' . $servicio;
            $mail->Body    = "Has recibido un nuevo mensaje desde el formulario de contacto de tu sitio web.<br><br>" .
                             "<b>Nombre:</b> " . htmlspecialchars($nombre) . "<br>" .
                             "<b>Correo:</b> " . htmlspecialchars($correo) . "<br>" .
                             "<b>Servicio Solicitado:</b> " . htmlspecialchars($servicio) . "<br><br>" .
                             "<b>Mensaje:</b><br>" . nl2br(htmlspecialchars($mensaje));

            $mail->send();

            $_SESSION['flash_success'] = '¡Gracias! Tu mensaje ha sido enviado.';
            $this->redirect('contact');

        } catch (Exception $e) {
            error_log("PHPMailer Error: " . $mail->ErrorInfo);
            $_SESSION['flash_error'] = 'Hubo un error al enviar tu mensaje. Intenta más tarde.';
            $this->redirect('contact');
        }
    }
}