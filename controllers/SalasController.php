<?php

require_once __DIR__ . '/../models/SalaModel.php';
require_once __DIR__ . '/../models/Conexion.php';
require_once "./controllers/AuthController.php";
class SalasController {

    private $modelo;

    public function __construct() {
        $conexion = (new Conexion)->conectar();
         AuthController::verificarSesion();

        $this->modelo = new SalaModel($conexion);
    }

    public function index(): void {
        $salas = $this->modelo->getSalas();
        include __DIR__ . '/../views/salas/listar_salas.php';
    }

    public function new(): void {
        include __DIR__ . '/../views/salas/new.php';
    }

    public function edit(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=salas');
            exit;
        }

        $sala = $this->modelo->getSala($id);
        include __DIR__ . '/../views/salas/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=salas');
            exit;
        }

        $datos = [
            'numero_sala' => $_POST['numero_sala'] ?? null,
            'capacidad'   => $_POST['capacidad'] ?? 0,
            'tipo'        => $_POST['tipo'] ?? ''
        ];

        $this->modelo->crearSala($datos);

        header('Location: index.php?action=salas');
        exit;
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=salas');
            exit;
        }

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=salas');
            exit;
        }

        $datos = [
            'numero_sala' => $_POST['numero_sala'] ?? null,
            'capacidad'   => $_POST['capacidad'] ?? 0,
            'tipo'        => $_POST['tipo'] ?? ''
        ];

        $this->modelo->actualizarSala($datos, $id);

        header('Location: index.php?action=salas');
        exit;
    }

    public function delete(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=salas');
            exit;
        }

        $this->modelo->eliminarSala($id);

        header('Location: index.php?action=salas');
        exit;
    }
}