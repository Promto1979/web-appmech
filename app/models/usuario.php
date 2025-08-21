<?php
// app/models/Usuario.php
// Ajusta la ruta si tu conexión está en otra ubicación:
require_once __DIR__ . '/../../config/conexion.php';

class Usuario {
    private $db;

    public function __construct(){
        // Intentamos varias formas comunes de obtener el PDO desde tu archivo de conexión
        if (class_exists('Conexion')) {
            // Si existe Conexion::Conectar() estático
            if (is_callable(['Conexion', 'Conectar'])) {
                $this->db = Conexion::Conectar();
            } else {
                // Intentamos new Conexion()
                $c = new Conexion();
                if (method_exists($c, 'conectar')) {
                    $this->db = $c->conectar();
                } elseif (method_exists($c, 'Conectar')) {
                    $this->db = $c->Conectar();
                } else {
                    throw new Exception("Clase Conexion encontrada pero sin método de conexión conocido.");
                }
            }
        } elseif (class_exists('Database') && is_callable(['Database','connect'])) {
            $this->db = Database::connect();
        } else {
            throw new Exception("No se encontró una clase de conexión válida. Ajusta la ruta en Usuario.php");
        }
    }

    // Detecta el nombre de la columna que almacena la contraseña en el array de usuario
    private function detectPasswordField(array $row) {
        $candidates = ['password','contraseña','contrasena','passwd','pass'];
        foreach ($candidates as $f) {
            if (array_key_exists($f, $row)) return $f;
        }
        return null;
    }

    public function verificarCredenciales($correo, $password) {
        $sql = "SELECT * FROM usuarios WHERE correo = :correo LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) return false;

        $pwField = $this->detectPasswordField($usuario);
        if (!$pwField) return false;

        if (password_verify($password, $usuario[$pwField])) {
            return $usuario;
        }
        return false;
    }

    public function buscarPorCorreo($correo) {
        $sql = "SELECT * FROM usuarios WHERE correo = :correo LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function guardarToken($id_usuario, $token) {
        // Intentamos varias columnas posibles para el token
        $tokenCandidates = ['token_recuperacion', 'token', 'reset_token'];

        foreach ($tokenCandidates as $col) {
            try {
                $sql = "UPDATE usuarios SET $col = :token WHERE id_usuario = :id";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':token' => $token, ':id' => $id_usuario]);
                // Si la ejecución no lanza excepción, asumimos que la columna existe y se actualizó
                return true;
            } catch (PDOException $e) {
                // si la columna no existe, la DB lanzará excepción; intentamos con la siguiente
                continue;
            }
        }
        return false;
    }

    public function buscarPorToken($token) {
        $tokenCandidates = ['token_recuperacion', 'token', 'reset_token'];

        foreach ($tokenCandidates as $col) {
            try {
                $sql = "SELECT * FROM usuarios WHERE $col = :token LIMIT 1";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':token' => $token]);
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($usuario) return $usuario;
            } catch (PDOException $e) {
                continue;
            }
        }
        return false;
    }

    public function actualizarPassword($id_usuario, $nuevoPassword) {
        $hash = password_hash($nuevoPassword, PASSWORD_DEFAULT);

        // Buscamos el usuario para detectar nombres de columnas existentes
        $sql = "SELECT * FROM usuarios WHERE id_usuario = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_usuario]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) return false;

        $pwField = $this->detectPasswordField($usuario) ?? 'password';

        // Buscamos si existe alguna columna de token para anularla
        $tokenCandidates = ['token_recuperacion', 'token', 'reset_token'];
        $tokenField = null;
        foreach ($tokenCandidates as $tf) {
            if (array_key_exists($tf, $usuario)) { $tokenField = $tf; break; }
        }

        if ($tokenField) {
            $sql = "UPDATE usuarios SET $pwField = :pass, $tokenField = NULL WHERE id_usuario = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':pass' => $hash, ':id' => $id_usuario]);
        } else {
            $sql = "UPDATE usuarios SET $pwField = :pass WHERE id_usuario = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':pass' => $hash, ':id' => $id_usuario]);
        }
    }
}
