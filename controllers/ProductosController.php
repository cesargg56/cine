<?php

require_once "./models/Conexion.php";
require_once "./models/ProductosModel.php";
require_once "./controllers/AuthController.php";

class ProductosController {

    private $modelo;

    public function __construct() {

        $conexion = (new Conexion())->conectar();
         AuthController::verificarSesion();

        $this->modelo = new ProductosModel($conexion);
    }

    /**
     * INDEX
     */
    public function index(): void {

        AuthController::verificarSesion();

        $productos = $this->modelo->getProductos();

        include "./views/productos/index.php";
    }

    /**
     * NEW
     */
    public function new(): void {

        AuthController::verificarSesion();

        include "./views/productos/new.php";
    }

    /**
     * CREATE
     */
    public function create(): void {

        AuthController::verificarSesion();

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->modelo->crearProducto($_POST);
        }

        header("Location: index.php?action=productos");
        exit();
    }

    /**
     * EDIT
     */
    public function edit(): void {

        AuthController::verificarSesion();

        $id = $_GET['id'] ?? null;

        if(!$id) {

            header("Location: index.php?action=productos");
            exit();
        }

        $producto = $this->modelo->getProducto((int)$id);

        include "./views/productos/edit.php";
    }

    /**
     * UPDATE
     */
    public function update(): void {

        AuthController::verificarSesion();

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->modelo->actualizarProducto($_POST);
        }

        header("Location: index.php?action=productos");
        exit();
    }

    /**
     * DELETE
     */
    public function delete(): void {

        AuthController::verificarSesion();

        $id = $_POST['id'] ?? null;

        if($id) {

            $this->modelo->eliminarProducto((int)$id);
        }

        header("Location: index.php?action=productos");
        exit();
    }
}