<?php

class DetalleVentaModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /**
     * AGREGAR DETALLE (CORRECTO SEGÚN TU BD)
     */
    public function agregarDetalle(array $data): bool {

        $sql = "INSERT INTO detalle_venta
                (id_venta, tipo, descripcion, cantidad, precio_unitario, subtotal)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "issidd",
            $data['id_venta'],
            $data['tipo'],
            $data['descripcion'],
            $data['cantidad'],
            $data['precio_unitario'],
            $data['subtotal']
        );

        return $stmt->execute();
    }

    /**
     * OBTENER DETALLE POR VENTA (CORRECTO)
     */
    public function getDetalleByVenta(int $id_venta): array {

        $sql = "SELECT *
                FROM detalle_venta
                WHERE id_venta = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id_venta);

        $stmt->execute();

        $result = $stmt->get_result();

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }
}