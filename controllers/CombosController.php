
<?php

require_once "./models/Conexion.php";
require_once "./models/CombosModel.php";
require_once "./models/DetalleComboModel.php";

class CombosController {

    private $modelo;
    private $detalleModelo;

    public function __construct() {

        $conexion = (new Conexion())->conectar();
         AuthController::verificarSesion();

        $this->modelo = new CombosModel($conexion);

        $this->detalleModelo =
            new DetalleComboModel($conexion);
    }

    public function index(): void {

        $combos = $this->modelo->getCombos();

        include "./views/combos/index.php";
    }

    public function new(): void {

        include "./views/combos/new.php";
    }

    public function create(): void {

        $this->modelo->crearCombo($_POST);

        header("Location: index.php?action=combos");
        exit();
    }

    public function edit(): void {

        $combo = $this->modelo->getCombo(
            $_GET['id']
        );

        include "./views/combos/edit.php";
    }

    public function update(): void {

        $this->modelo->actualizarCombo($_POST);

        header("Location: index.php?action=combos");
        exit();
    }

    public function delete(): void {

        $this->modelo->eliminarCombo(
            $_POST['id']
        );

        header("Location: index.php?action=combos");
        exit();
    }

    public function detalle(): void {

        $productos =
            $this->detalleModelo
            ->getProductosCombo($_GET['id']);

        include "./views/combos/detalle.php";
    }
}