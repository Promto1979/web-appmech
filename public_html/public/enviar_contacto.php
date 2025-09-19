<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Ruta al autoload de PHPMailer (ajusta si usas Composer)
require_once __DIR__ . '/../../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Captura de datos del formulario
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $servicio = $_POST['servicio'] ?? '';
    $mensaje = $_POST['mensaje'] ?? '';

    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP (Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'mechanixtallerauto@gmail.com';     // tu correo Gmail
        $mail->Password = 'bhvb ovrn kupk mdyg';              // contraseña de aplicación
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Remitente
        $mail->setFrom('mechanixtallerauto@gmail.com', 'Mechanix Taller Automotriz');

        // Destinatario
        $mail->addAddress('mechanixtallerauto@gmail.com', 'Mechanix Taller');

        // Responder al correo del cliente
        if (!empty($correo)) {
            $mail->addReplyTo($correo, $nombre);
        }

        // Contenido
        $mail->isHTML(true);
        $mail->Subject = "Nuevo mensaje de contacto - Mechanix";
        $mail->Body = "
            <h2>Nuevo mensaje desde el formulario de contacto</h2>
            <p><strong>Nombre:</strong> {$nombre}</p>
            <p><strong>Correo:</strong> {$correo}</p>
            <p><strong>Servicio:</strong> {$servicio}</p>
            <p><strong>Mensaje:</strong><br>{$mensaje}</p>
        ";

        // Enviar
        if ($mail->send()) {
            echo "<script>
                alert('✅ Mensaje enviado correctamente.');
                window.location.href = '/proyectomvc_mech/contact.php';
            </script>";
        } else {
            echo "<script>
                alert('❌ Error al enviar el mensaje. Intenta nuevamente.');
                window.location.href = '/proyectomvc_mech/contact.php';
            </script>";
        }

    } catch (Exception $e) {
        echo "<script>
            alert('❌ Error: {$mail->ErrorInfo}');
            window.location.href = '/proyectomvc_mech/contact.php';
        </script>";
    }
} else {
    echo "Acceso inválido.";
}