<?php
// app/controllers/AuthController.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../libs/vendor/autoload.php';
require_once __DIR__ . '/../../config/conexion.php';

class AuthController
{
    /* ========= VISTAS ========= */

    public function login(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Recuperar cookie para el campo de correo en el login
        $correoGuardado = $_COOKIE['correo_guardado'] ?? '';

        // Pasar la variable a la vista
        require __DIR__ . '/../views/auth/login.php';
    }


    public function mostrarRecuperar(): void {
        require __DIR__ . '/../views/auth/recuperar.php';
    }

    public function mostrarReset(): void
    {
        $token = $_GET['token'] ?? '';
        if ($token === '') {
            $this->flashAndGo('Token inválido', 'recuperar');
        }

        $conn = Conexion::Conectar();
        $stmt = $conn->prepare("SELECT expira_reset FROM usuarios WHERE token_reset = :t");
        $stmt->bindParam(':t', $token, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() !== 1) {
            $this->flashAndGo('Token inválido', 'recuperar');
        }

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (strtotime($row['expira_reset'] ?? '1970-01-01') <= time()) {
            $this->flashAndGo('El enlace ha expirado', 'recuperar');
        }

        require __DIR__ . '/../views/auth/reset_password.php';
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

    // Cerrar sesión y borrar cookies
        session_unset();
        session_destroy();
        setcookie("correo_guardado", "", time() - 3600, "/");

    // Redirigir directamente al login en public
        header("Location: http://localhost/proyectomvc_mech/public/index.php?ruta=login");
        exit;
    }


    /* ========= ACCIONES ========= */

    public function procesarLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $correo = $_POST['correo'] ?? ($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($correo === '' || $password === '') {
            $this->flashAndGo('Debe ingresar usuario y contraseña', 'login');
        }

        $conn = Conexion::Conectar();
        $stmt = $conn->prepare("SELECT id_usuario, correo, contraseña, rol FROM usuarios WHERE correo = :c");
        $stmt->bindParam(':c', $correo, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() !== 1) {
            $this->flashAndGo('Usuario no encontrado', 'login');
        }

        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!password_verify($password, $u['contraseña'])) {
            $this->flashAndGo('Contraseña incorrecta', 'login');
        }

        // ✅ Login correcto: guardar datos en sesión
        $_SESSION['id_usuario'] = $u['id_usuario'];
        $_SESSION['correo'] = $u['correo'];
        $_SESSION['rol'] = $u['rol'] ?? null;

        // ✅ Guardar cookie si marcó "Recordar"
        if (!empty($_POST['recordar'])) {
            setcookie("correo_guardado", $correo, time() + (86400 * 30), "/"); // 30 días
        } else {
            setcookie("correo_guardado", "", time() - 3600, "/");
        }

        // ✅ Redirigir al dashboard real
        header("Location: http://localhost/proyectomvc_mech/dashboard/index.php");
        exit;
    }

    public function procesarRecuperar(): void
    {
        $correo = $_POST['correo'] ?? '';
        if ($correo === '') {
            $this->flashAndGo('Debe ingresar un correo válido', 'recuperar');
        }

        $conn = Conexion::Conectar();
        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = :c");
        $stmt->bindParam(':c', $correo, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() !== 1) {
            $this->flashAndGo('El correo no está registrado en el sistema.', 'recuperar');
        }

        $token = bin2hex(random_bytes(16));
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $up = $conn->prepare("UPDATE usuarios SET token_reset=:t, expira_reset=:e WHERE correo=:c");
        $up->bindParam(':t', $token, PDO::PARAM_STR);
        $up->bindParam(':e', $expira, PDO::PARAM_STR);
        $up->bindParam(':c', $correo, PDO::PARAM_STR);
        $up->execute();

        $link = "http://localhost/proyectomvc_mech/public/index.php?ruta=auth&accion=mostrarReset&token={$token}";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'mechanixtallerauto@gmail.com';
            $mail->Password = 'bhvb ovrn kupk mdyg'; // ⚠️ app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('mechanixtallerauto@gmail.com', 'Mechanix');
            $mail->addAddress($correo);

            $mail->isHTML(true);
            $mail->Subject = "Recuperación de contraseña - Mechanix";
            $mail->Body = "
                <h3>Recuperación de contraseña</h3>
                <p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p>
                <p><a href='{$link}'>{$link}</a></p>
                <p>Este enlace expira en 1 hora.</p>
            ";

            $mail->send();
            $this->flashAndGo('Se ha enviado un correo con instrucciones para restablecer tu contraseña.', 'login');
        } catch (Exception $e) {
            $this->flashAndGo('No se pudo enviar el correo. Intenta más tarde.', 'recuperar');
        }
    }

    public function procesarReset(): void
    {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmar = $_POST['confirmar'] ?? '';

        if ($token === '' || $password === '' || $confirmar === '') {
            $this->flashAndGo('Datos inválidos', 'login');
        }

        if ($password !== $confirmar) {
            echo "<script>alert('Las contraseñas no coinciden'); window.location='index.php?ruta=reset_password&token={$token}';</script>";
            exit;
        }

        $conn = Conexion::Conectar();
        $stmt = $conn->prepare("SELECT id_usuario, expira_reset FROM usuarios WHERE token_reset = :t");
        $stmt->bindParam(':t', $token, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() !== 1) {
            $this->flashAndGo('Token inválido', 'recuperar');
        }

        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        if (strtotime($u['expira_reset'] ?? '1970-01-01') <= time()) {
            $this->flashAndGo('El enlace ha expirado', 'recuperar');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $up = $conn->prepare("UPDATE usuarios SET contraseña=:p, token_reset=NULL, expira_reset=NULL WHERE id_usuario=:id");
        $up->bindParam(':p', $hash, PDO::PARAM_STR);
        $up->bindParam(':id', $u['id_usuario'], PDO::PARAM_INT);
        $up->execute();

        $this->flashAndGo('✅ Contraseña actualizada correctamente', 'login');
    }

    /* ========= UTILIDADES ========= */

    private function flashAndGo(string $mensaje, string $ruta): void
    {
        echo "<script>alert('" . addslashes($mensaje) . "'); window.location='index.php?ruta={$ruta}';</script>";
        exit;
    }
}
