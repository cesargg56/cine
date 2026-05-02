<?php

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/RolModel.php';
require_once __DIR__ . '/../models/Conexion.php';
require_once "./controllers/AuthController.php";
class UsuariosController {

    private $modelo;
    private $rolModel;

    public function __construct() {
        $conexion = (new Conexion)->conectar();
         AuthController::verificarSesion();

        $this->modelo   = new UsuarioModel($conexion);
        $this->rolModel = new RolModel($conexion);
    }

    public function index(): void {
        $usuarios = $this->modelo->getUsuarios();
        include __DIR__ . '/../views/usuarios/listar_usuarios.php';
    }

    public function new(): void {
        $roles = $this->rolModel->getRoles();
        include __DIR__ . '/../views/usuarios/new.php';
    }

    public function edit(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $usuario = $this->modelo->getUsuario($id);
        $roles   = $this->rolModel->getRoles();

        include __DIR__ . '/../views/usuarios/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $datos = [
            'nombre'      => trim($_POST['nombre'] ?? ''),
            'usuario'     => trim($_POST['usuario'] ?? ''),
            'correo'      => trim($_POST['correo'] ?? ''),
            'contrasena'  => password_hash($_POST['contrasena'] ?? '', PASSWORD_DEFAULT),
            'id_rol'      => $_POST['id_rol'] ?? null
        ];

        $this->modelo->crearUsuario($datos);

        header('Location: index.php?action=usuarios');
        exit;
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $datos = [
            'nombre'  => trim($_POST['nombre'] ?? ''),
            'usuario' => trim($_POST['usuario'] ?? ''),
            'correo'  => trim($_POST['correo'] ?? ''),
            'id_rol'  => $_POST['id_rol'] ?? null
        ];

        if (!empty($_POST['contrasena'])) {
            $datos['contrasena'] = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
        }

        $this->modelo->actualizarUsuario($datos, $id);

        header('Location: index.php?action=usuarios');
        exit;
    }

    public function delete(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $this->modelo->eliminarUsuario($id);

        header('Location: index.php?action=usuarios');
        exit;
    }
}