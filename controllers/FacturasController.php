<?php

require_once __DIR__ . '/../models/FacturaModel.php';
require_once __DIR__ . '/../models/Conexion.php';
require_once __DIR__ . '/../models/VentaModel.php';
require_once "./controllers/AuthController.php";

class FacturasController {

    private $modelo;
    private $ventasModel;

    public function __construct() {

        $conexion = (new Conexion)->conectar();

        AuthController::verificarSesion();

        $this->modelo = new FacturaModel($conexion);
        $this->ventasModel = new VentaModel($conexion);
    }

    /**
     * LISTAR FACTURAS
     */
    public function index(): void {

        $facturas = $this->modelo->getFacturas();

        include __DIR__ . '/../views/facturas/listar_facturas.php';
    }

    /**
     * VER FACTURA
     */
    public function ver(): void {

        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=facturas');
            exit;
        }

        $factura = $this->modelo->getFactura($id);

        if (!$factura) {
            die("Factura no existe");
        }

        $detalles = $this->modelo->getDetalleFactura($factura['id_venta']);

        include __DIR__ . '/../views/facturas/ver.php';
    }

    /**
     * CREAR FACTURA DESDE VENTA
     */
    public function crearDesdeVenta(): void {

        $id_venta = $_GET['id_venta'] ?? null;

        if (!$id_venta) {
            header("Location: index.php?action=ventas");
            exit;
        }

        // ✔ método CORRECTO (ya arreglado en modelo)
        $venta = $this->ventasModel->getVentaById($id_venta);

        if (!$venta) {
            die("Venta no existe");
        }

        $id_factura = $this->modelo->crearFactura([
            "id_venta" => $id_venta,
            "nit" => "CF",
            "nombre_factura" => $venta['cliente']
        ]);

        header("Location: index.php?action=facturas_ver&id=$id_factura");
        exit;
    }
}