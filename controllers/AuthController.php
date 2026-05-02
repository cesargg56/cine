
<?php

require_once __DIR__ . "/../models/AuthModel.php";
require_once __DIR__ . "/../models/Conexion.php";

class AuthController {

    private $modelo;

    public function __construct() {

        $conexion = (new Conexion())->conectar();
        $this->modelo = new AuthModel($conexion);
    }



    /**
     * MOSTRAR LOGIN
     */
    public function index(): void {

        // Evitar cache
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");

        include __DIR__ . "/../views/login.php";
    }

    /**
     * LOGIN
     */
    public function login(): void {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header("Location: index.php?action=login");
            exit();
        }

        $usuario = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($usuario) || empty($password)) {

            $error = "Todos los campos son obligatorios.";
            include __DIR__ . "/../views/login.php";
            return;
        }

        $usuario = $this->modelo->login($usuario, $password);

        if ($usuario) {

            session_regenerate_id(true);

            $_SESSION['usuario'] = [
                'id_usuario' => $usuario['id_usuario'],
                'nombre'     => $usuario['nombre'],
                'usuario'   => $usuario['usuario'],
                'id_rol'     => $usuario['id_rol']
            ];

            header("Location: index.php?action=dashboard");
            exit();

        } else {

            $error = "Usuario o contraseña incorrectos.";
            include __DIR__ . "/../views/login.php";
        }
    }

    /**
     * LOGOUT
     */
    public function logout(): void {

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();

        header("Location: index.php?action=login");
        exit();
    }

    /**
     * VERIFICAR SESION
     */
    public static function verificarSesion(): void {

        if (!isset($_SESSION['usuario'])) {

            header("Location: index.php?action=login");
            exit();
        }

        // Evitar cache
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
    }
}