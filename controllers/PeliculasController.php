<?php

require_once __DIR__ . '/../models/PeliculaModel.php';
require_once __DIR__ . '/../models/Conexion.php';
require_once "./controllers/AuthController.php";
class PeliculasController {

    private $modelo;

    public function __construct() {
        $conexion = (new Conexion)->conectar();
         AuthController::verificarSesion();

        $this->modelo = new PeliculaModel($conexion);
    }

    /* =====================================================
     * VISTAS
     * ===================================================== */

    // LISTAR
    public function index(): void {
        $peliculas = $this->modelo->getPeliculas();
        include __DIR__ . '/../views/Peliculas/listar_peliculas.php';
    }

    // FORM NUEVO
    public function new(): void {
        include __DIR__ . '/../views/Peliculas/new.php';
    }

    // FORM EDITAR
    public function edit(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=peliculas');
            exit;
        }

        $pelicula = $this->modelo->getPelicula($id);
        include __DIR__ . '/../views/Peliculas/edit.php';
    }

    /* =====================================================
     * ACCIONES
     * ===================================================== */

    // CREAR
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=peliculas');
            exit;
        }

        $datos = [
            'titulo'          => trim($_POST['titulo'] ?? ''),
            'genero'          => trim($_POST['genero'] ?? ''),
            'duracion'        => intval($_POST['duracion'] ?? 0),
            'clasificacion'   => trim($_POST['clasificacion'] ?? ''),
            'fecha_estreno'   => $_POST['fecha_estreno'] ?? null
        ];

        $this->modelo->crearPelicula($datos);

        header('Location: index.php?action=peliculas');
        exit;
    }

    // ACTUALIZAR
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=peliculas');
            exit;
        }

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=peliculas');
            exit;
        }

        $datos = [
            'titulo'          => trim($_POST['titulo'] ?? ''),
            'genero'          => trim($_POST['genero'] ?? ''),
            'duracion'        => intval($_POST['duracion'] ?? 0),
            'clasificacion'   => trim($_POST['clasificacion'] ?? ''),
            'fecha_estreno'   => $_POST['fecha_estreno'] ?? null
        ];

        $this->modelo->actualizarPelicula($datos, $id);

        header('Location: index.php?action=peliculas');
        exit;
    }

    // ELIMINAR
    public function delete(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=peliculas');
            exit;
        }

        $this->modelo->eliminarPelicula($id);

        header('Location: index.php?action=peliculas');
        exit;
    }
}