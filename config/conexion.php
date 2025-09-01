<?php
// Mostrar errores en pantalla (útil para depuración; desactívalo en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// === CONFIGURACIÓN DE BASE DE DATOS ===
//Variables de produccion
//define("DB_HOST", "sql201.infinityfree.com");
//define("DB_NAME", "if0_39803439_mechanix_db");
//define("DB_USER", "if0_39803439");
//define("DB_PASS", "Mechanix2025");




// === CONEXIÓN A BD ===
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

// === PROCESAR LOGIN ===
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $clave  = trim($_POST["clave"] ?? "");

    if ($correo === "" || $clave === "") {
        die("⚠️ Debes ingresar correo y contraseña");
    }

    try {
        // Consulta usando la columna 'password'
        $sql = "SELECT id_usuario, correo, password, rol FROM usuarios WHERE correo = :correo LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["correo" => $correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Contraseña con password_hash()
            if (password_verify($clave, $user["password"])) {
                session_start();
                $_SESSION["usuario_id"] = $user["id_usuario"];
                $_SESSION["correo"] = $user["correo"];
                $_SESSION["rol"] = $user["rol"];
                header("Location: dashboard.php");
                exit;
            } 
            // Contraseña en texto plano (no recomendado)
            elseif ($clave === $user["password"]) {
                session_start();
                $_SESSION["usuario_id"] = $user["id_usuario"];
                $_SESSION["correo"] = $user["correo"];
                $_SESSION["rol"] = $user["rol"];
                header("Location: dashboard.php");
                exit;
            } else {
                echo "❌ Contraseña incorrecta";
            }
        } else {
            echo "❌ No existe un usuario con ese correo";
        }
    } catch (Exception $e) {
        echo "⚠️ Error en la consulta: " . $e->getMessage();
    }
}
?>

