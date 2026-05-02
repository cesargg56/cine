<?php

require_once __DIR__ . '/../models/FuncionModel.php';
require_once __DIR__ . '/../models/PeliculaModel.php';
require_once __DIR__ . '/../models/SalaModel.php';
require_once __DIR__ . '/../models/Conexion.php';
require_once "./controllers/AuthController.php";
class FuncionesController {

    private $modelo;
    private $peliculaModel;
    private $salaModel;

    public function __construct() {
        $conexion = (new Conexion)->conectar();
 AuthController::verificarSesion();

        $this->modelo        = new FuncionModel($conexion);
        $this->peliculaModel = new PeliculaModel($conexion);
        $this->salaModel     = new SalaModel($conexion);
    }

    /* =====================================================
     * VISTAS
     * ===================================================== */

    // LISTAR FUNCIONES
    public function index(): void {
        $funciones = $this->modelo->getFunciones();
        include __DIR__ . '/../views/funciones/listar_funciones.php';
    }

    // FORM NUEVA FUNCIÓN
    public function new(): void {
        $peliculas = $this->peliculaModel->getPeliculas();
        $salas     = $this->salaModel->getSalas();

        include __DIR__ . '/../views/funciones/new.php';
    }

    // FORM EDITAR
    public function edit(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=funciones');
            exit;
        }

        $funcion   = $this->modelo->getFuncion($id);
        $peliculas = $this->peliculaModel->getPeliculas();
        $salas     = $this->salaModel->getSalas();

        include __DIR__ . '/../views/funciones/edit.php';
    }

    /* =====================================================
     * ACCIONES
     * ===================================================== */

    // CREAR
public function create(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=funciones');
        exit;
    }

    $datos = [
        'id_pelicula'        => $_POST['id_pelicula'] ?? null,
        'id_sala'            => $_POST['id_sala'] ?? null,
        'fecha'              => $_POST['fecha'] ?? null,
        'hora'               => $_POST['hora'] ?? null,
        'precio'             => $_POST['precio'] ?? 0,
        'id_estado_funcion'  => $_POST['id_estado_funcion'] ?? 1 // 👈 IMPORTANTE
    ];

    $this->modelo->crearFuncion($datos);

    header('Location: index.php?action=funciones');
    exit;
}

    // ACTUALIZAR
public function update(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=funciones');
        exit;
    }

    $id = $_POST['id'] ?? null;

    if (!$id) {
        header('Location: index.php?action=funciones');
        exit;
    }

    $datos = [
        'id_pelicula'        => $_POST['id_pelicula'],
        'id_sala'            => $_POST['id_sala'],
        'fecha'              => $_POST['fecha'],
        'hora'               => $_POST['hora'],
        'precio'             => $_POST['precio'],
        'id_estado_funcion'  => $_POST['id_estado_funcion']
    ];

    $this->modelo->actualizarFuncion($datos, $id);

    header('Location: index.php?action=funciones');
    exit;
}

    // ELIMINAR
    public function delete(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=funciones');
            exit;
        }

        $this->modelo->eliminarFuncion($id);

        header('Location: index.php?action=funciones');
        exit;
    }
}