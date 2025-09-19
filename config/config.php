<?php
// config/config.php

// 1. Cargar el autoloader de Composer para poder usar la librería Dotenv.
// La ruta sube un nivel desde 'config' a la raíz del proyecto para encontrar 'vendor'.
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Cargar las variables del archivo .env a PHP.
// createImmutable() busca el .env en la carpeta padre (la raíz del proyecto).
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// =============================
// DEFINIR CONSTANTES DESDE .ENV
// =============================

// Ruta absoluta a la raíz del proyecto.
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// URL base del proyecto (leída desde .env).
if (!defined('BASE_URL')) {
    define('BASE_URL', $_ENV['BASE_URL']);
}

// Configuración de la base de datos (leída desde .env).
define('DB_HOST', $_ENV['DB_HOST']);
define('DB_NAME', $_ENV['DB_NAME']);
define('DB_USER', $_ENV['DB_USER']);
define('DB_PASS', $_ENV['DB_PASS']);
define('DB_CHARSET', $_ENV['DB_CHARSET']);