<?php

require_once "./models/Conexion.php";
require_once "./models/VentaModel.php";
require_once "./models/ClienteModel.php";
require_once "./models/BoletosModel.php";
require_once "./models/ProductosModel.php";
require_once "./models/FuncionModel.php";
require_once "./models/AsientoModel.php";
require_once "./models/DetalleVentaModel.php";
require_once "./models/FacturaModel.php";

class VentasController {

    private $ventas;
    private $clientes;
    private $boletos;
    private $productos;
    private $funciones;
    private $asientos;
    private $detalle;
    private $factura;

    public function __construct() {

        $conn = (new Conexion())->conectar();

        $this->ventas    = new VentaModel($conn);
        $this->clientes  = new ClienteModel($conn);
        $this->boletos   = new BoletosModel($conn);
        $this->productos = new ProductosModel($conn);
        $this->funciones = new FuncionModel($conn);
        $this->asientos  = new AsientoModel($conn);
        $this->detalle   = new DetalleVentaModel($conn);
        $this->factura   = new FacturaModel($conn);
    }

    public function index(): void {

        $ventas = $this->ventas->getVentas();
        include "./views/ventas/listar_ventas.php";
    }

    public function new(): void {

        $clientes  = $this->clientes->getClientes();
        $productos = $this->productos->getProductos();
        $funciones = $this->funciones->getFunciones();
        $asientos  = $this->asientos->getAsientos();

        include "./views/ventas/new.php";
    }

    public function create(): void {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario'])) {
            die("Error: usuario no autenticado");
        }

        // 🔥 VALIDAR ASIENTO
        if ($this->boletos->asientoOcupado($_POST['id_funcion'], $_POST['id_asiento'])) {
            die("Error: el asiento ya está ocupado en esta función");
        }

        // 🧾 CREAR VENTA
        $id_venta = $this->ventas->crearVenta([
            "id_cliente" => $_POST['id_cliente'],
            "id_usuario" => $_SESSION['usuario']['id_usuario'],
            "total"      => $_POST['total']
        ]);

        if (!$id_venta) {
            die("Error al crear venta");
        }

        // 🎟️ BOLETO
        $boleto = $this->boletos->crearBoleto([
            "id_venta"          => $id_venta,
            "id_funcion"        => $_POST['id_funcion'],
            "id_asiento"        => $_POST['id_asiento'],
            "id_estado_boleto"  => 2,
            "precio"            => $_POST['precio_boleto']
        ]);

        if (!$boleto) {
            die("Error al crear boleto");
        }

        // 🍿 DETALLE PRODUCTOS
        if (!empty($_POST['productos'])) {

            foreach ($_POST['productos'] as $p) {

                $this->detalle->agregarDetalle([
                    "id_venta"        => $id_venta,
                    "tipo"            => "producto",
                    "descripcion"     => "Producto",
                    "cantidad"        => $p['cantidad'],
                    "precio_unitario" => $p['precio'],
                    "subtotal"        => $p['cantidad'] * $p['precio']
                ]);
            }
        }

        // 👇 OBTENER CLIENTE REAL (IMPORTANTE)
$cliente = $this->clientes->getCliente($_POST['id_cliente']);
        // 🧾 FACTURA AUTOMÁTICA
        $this->factura->crearFactura([
            "id_venta"        => $id_venta,
            "nit"             => "CF",
            "nombre_factura"  => $cliente['nombre'] ?? 'Consumidor Final'
        ]);

        header("Location: index.php?action=ventas");
        exit;
    }
}