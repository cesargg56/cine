<?php

require_once __DIR__ . '/../models/PagoModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class PagosController {

    private $modelo;

    public function __construct() {
        $conexion = (new Conexion)->conectar();
        $this->modelo = new PagoModel($conexion);
         AuthController::verificarSesion();

    }

    public function index(): void {
        $pagos = $this->modelo->getPagos();
        include __DIR__ . '/../views/pagos/listar_pagos.php';
    }

    public function show(): void {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=pagos');
            exit;
        }

        $pago = $this->modelo->getPago($id);
        include __DIR__ . '/../views/pagos/ver.php';
    }
}