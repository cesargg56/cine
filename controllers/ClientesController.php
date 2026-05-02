<?php

require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/Conexion.php';
require_once "./controllers/AuthController.php";
class ClientesController {

    private $modelo;

    public function __construct() {
         AuthController::verificarSesion();

        $conexion = (new Conexion)->conectar();
        $this->modelo = new ClienteModel($conexion);
    }

    public function index(): void {
        $clientes = $this->modelo->getClientes();
        include __DIR__ . '/../views/clientes/listar_clientes.php';
    }

    public function new(): void {
        include __DIR__ . '/../views/clientes/new.php';
    }

    public function edit(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=clientes');
            exit;
        }

        $cliente = $this->modelo->getCliente($id);
        include __DIR__ . '/../views/clientes/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=clientes');
            exit;
        }

        $datos = [
            'nombre'   => trim($_POST['nombre'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'correo'   => trim($_POST['correo'] ?? '')
        ];

        $this->modelo->crearCliente($datos);

        header('Location: index.php?action=clientes');
        exit;
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=clientes');
            exit;
        }

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=clientes');
            exit;
        }

        $datos = [
            'nombre'   => trim($_POST['nombre'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'correo'   => trim($_POST['correo'] ?? '')
        ];

        $this->modelo->actualizarCliente($datos, $id);

        header('Location: index.php?action=clientes');
        exit;
    }

    public function delete(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=clientes');
            exit;
        }

        $this->modelo->eliminarCliente($id);

        header('Location: index.php?action=clientes');
        exit;
    }
}