<?php

class FacturaModel {

    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    /**
     * LISTAR FACTURAS
     */
    public function getFacturas(): array {

        $sql = "SELECT 
                    f.id_factura,
                    f.id_venta,
                    f.numero_factura,
                    f.nit,
                    f.nombre_factura,
                    f.fecha,
                    v.total,
                    c.nombre AS cliente,
                    u.nombre AS usuario
                FROM facturas f
                INNER JOIN ventas v ON f.id_venta = v.id_venta
                INNER JOIN clientes c ON v.id_cliente = c.id_cliente
                INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
                ORDER BY f.id_factura DESC";

        $res = $this->conexion->query($sql);

        $data = [];

        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }

        return $data;
    }

    /**
     * OBTENER UNA FACTURA
     */
    public function getFactura(int $id): ?array {

        $sql = "SELECT 
                    f.id_factura,
                    f.id_venta,
                    f.numero_factura,
                    f.nit,
                    f.nombre_factura,
                    f.fecha,
                    v.total,
                    c.nombre AS cliente,
                    u.nombre AS usuario
                FROM facturas f
                INNER JOIN ventas v ON f.id_venta = v.id_venta
                INNER JOIN clientes c ON v.id_cliente = c.id_cliente
                INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
                WHERE f.id_factura = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    /**
     * CREAR FACTURA (CORREGIDO)
     */
    public function crearFactura(array $datos): int {

        // 🔥 VALIDACIÓN CLAVE
        if (empty($datos['id_venta'])) {
            die("Error: id_venta vacío, no se puede crear factura");
        }

        $numero = "FAC-" . date("YmdHis");

        $nit = $datos['nit'] ?? 'CF';
        $nombre = $datos['nombre_factura'] ?? 'CONSUMIDOR FINAL';

        $sql = "INSERT INTO facturas 
                (id_venta, numero_factura, nit, nombre_factura)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error SQL: " . $this->conexion->error);
        }

        $stmt->bind_param(
            "isss",
            $datos['id_venta'],
            $numero,
            $nit,
            $nombre
        );

        if (!$stmt->execute()) {
            die("Error al crear factura: " . $stmt->error);
        }

        // 🔥 FIX IMPORTANTE
        return $stmt->insert_id ?: 0;
    }

    /**
     * DETALLE FACTURA
     */
    public function getDetalleFactura(int $id_venta): array {

        $sql = "SELECT 
                    tipo,
                    descripcion,
                    cantidad,
                    precio_unitario,
                    subtotal
                FROM detalle_venta
                WHERE id_venta = ?";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id_venta);
        $stmt->execute();

        $res = $stmt->get_result();

        $data = [];

        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }

        return $data;
    }
}