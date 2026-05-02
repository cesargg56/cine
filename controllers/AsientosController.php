<?php

require_once __DIR__ . '/../models/AsientoModel.php';
require_once __DIR__ . '/../models/SalaModel.php';
require_once __DIR__ . '/../models/Conexion.php';
require_once "./controllers/AuthController.php";
class AsientosController {

    private $modelo;
    private $salaModel;

    public function __construct() {
         AuthController::verificarSesion();
        $conexion = (new Conexion)->conectar();
        $this->modelo = new AsientoModel($conexion);
        $this->salaModel = new SalaModel($conexion);
    }

    public function index(): void {
        $asientos = $this->modelo->getAsientos();
        include __DIR__ . '/../views/asientos/listar_asientos.php';
    }

    public function new(): void {
        $salas = $this->salaModel->getSalas();
        include __DIR__ . '/../views/asientos/new.php';
    }

    public function edit(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=asientos');
            exit;
        }

        $asiento = $this->modelo->getAsiento($id);
        $salas   = $this->salaModel->getSalas();

        include __DIR__ . '/../views/asientos/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=asientos');
            exit;
        }

        $datos = [
            'id_sala' => $_POST['id_sala'] ?? null,
            'numero'  => $_POST['numero'] ?? ''
        ];

        $this->modelo->crearAsiento($datos);

        header('Location: index.php?action=asientos');
        exit;
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=asientos');
            exit;
        }

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=asientos');
            exit;
        }

        $datos = [
            'id_sala' => $_POST['id_sala'] ?? null,
            'numero'  => $_POST['numero'] ?? ''
        ];

        $this->modelo->actualizarAsiento($datos, $id);

        header('Location: index.php?action=asientos');
        exit;
    }

    public function delete(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=asientos');
            exit;
        }

        $this->modelo->eliminarAsiento($id);

        header('Location: index.php?action=asientos');
        exit;
    }
}