<?php
// middleware/auth_middleware.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si no existe la sesión → redirigir al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: http://localhost/proyectomvc_mech/public/index.php?ruta=login");
    exit;
}