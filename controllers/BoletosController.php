<?php

require_once "./models/Conexion.php";
require_once "./models/BoletosModel.php";

class BoletosController {

    private $modelo;

    public function __construct() {

        $conexion = (new Conexion())->conectar();

        $this->modelo =
            new BoletosModel($conexion);
    }

    public function index(): void {

        $boletos =
            $this->modelo->getBoletos();

        include "./views/boletos/listar_boletos.php";
    }

    public function ticket(): void {

        $boleto =
            $this->modelo->getBoleto(
                $_GET['id']
            );

        include "./views/boletos/ticket.php";
    }
}