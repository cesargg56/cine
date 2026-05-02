<?php

require_once "./models/Conexion.php";
require_once "./models/EstadosFuncionModel.php";

class EstadosFuncionController {

    private $modelo;

    public function __construct() {

        $conexion = (new Conexion())->conectar();
         AuthController::verificarSesion();

        $this->modelo =
            new EstadosFuncionModel($conexion);
    }

    /**
     * INDEX
     */
    public function index(): void {

        $estados =
            $this->modelo->getEstados();

        include "./views/estados_funcion/index.php";
    }

    /**
     * NEW
     */
    public function new(): void {

        include "./views/estados_funcion/new.php";
    }

    /**
     * CREATE
     */
    public function create(): void {

        $this->modelo->crearEstado($_POST);

        header(
            "Location: index.php?action=estados_funcion"
        );
    }

    /**
     * EDIT
     */
    public function edit(): void {

        $estado =
            $this->modelo->getEstado(
                $_GET['id']
            );

        include "./views/estados_funcion/edit.php";
    }

    /**
     * UPDATE
     */
    public function update(): void {

        $this->modelo->actualizarEstado($_POST);

        header(
            "Location: index.php?action=estados_funcion"
        );
    }

    /**
     * DELETE
     */
    public function delete(): void {

        $this->modelo->eliminarEstado(
            $_POST['id']
        );

        header(
            "Location: index.php?action=estados_funcion"
        );
    }
}