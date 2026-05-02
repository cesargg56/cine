<?php

require_once __DIR__ . '/../models/RolModel.php';
require_once __DIR__ . '/../models/Conexion.php';
require_once "./controllers/AuthController.php";
class RolesController {

    private $modelo;

    public function __construct() {
        $conexion = (new Conexion)->conectar();
         AuthController::verificarSesion();

        $this->modelo = new RolModel($conexion);
    }

    public function index(): void {
        $roles = $this->modelo->getRoles();
        include __DIR__ . '/../views/roles/listar_roles.php';
    }

    public function new(): void {
        include __DIR__ . '/../views/roles/new.php';
    }

    public function edit(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=roles');
            exit;
        }

        $rol = $this->modelo->getRol($id);
        include __DIR__ . '/../views/roles/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=roles');
            exit;
        }

        $datos = [
            'nombre' => trim($_POST['nombre'] ?? '')
        ];

        $this->modelo->crearRol($datos);

        header('Location: index.php?action=roles');
        exit;
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=roles');
            exit;
        }

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=roles');
            exit;
        }

        $datos = [
            'nombre' => trim($_POST['nombre'] ?? '')
        ];

        $this->modelo->actualizarRol($datos, $id);

        header('Location: index.php?action=roles');
        exit;
    }

    public function delete(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=roles');
            exit;
        }

        $this->modelo->eliminarRol($id);

        header('Location: index.php?action=roles');
        exit;
    }
}