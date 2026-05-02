<?php

require_once "./controllers/AuthController.php";

class DashboardController {

    public function index(): void {

        AuthController::verificarSesion();

        include "./views/dashboard/index.php";
    }
}