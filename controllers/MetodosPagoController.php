
<?php

require_once "./models/Conexion.php";
require_once "./models/MetodosPagoModel.php";
require_once "./controllers/AuthController.php";


class MetodosPagoController {

    private $modelo;

    public function __construct() {

        $conexion = (new Conexion())->conectar();
         AuthController::verificarSesion();

        $this->modelo =
            new MetodosPagoModel($conexion);
    }

    /**
     * INDEX
     */
    public function index(): void {

        $metodos =
            $this->modelo->getMetodos();

        include "./views/metodos_pago/listar_metodos_pago.php";
    }

    /**
     * NEW
     */
    public function new(): void {

        include "./views/metodos_pago/new.php";
    }

    /**
     * CREATE
     */
    public function create(): void {

        $this->modelo->crearMetodo($_POST);

        header(
            "Location: index.php?action=metodos_pago"
        );
    }

    /**
     * EDIT
     */
    public function edit(): void {

        $metodo =
            $this->modelo->getMetodo(
                $_GET['id']
            );

        include "./views/metodos_pago/edit.php";
    }

    /**
     * UPDATE
     */
    public function update(): void {

        $this->modelo->actualizarMetodo($_POST);

        header(
            "Location: index.php?action=metodos_pago"
        );
    }

    /**
     * DELETE
     */
    public function delete(): void {

        $this->modelo->eliminarMetodo(
            $_POST['id']
        );

        header(
            "Location: index.php?action=metodos_pago"
        );
    }
}