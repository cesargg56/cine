

<?php

class DetalleComboModel {

    private $conexion;

    public function __construct($conexion) {

        $this->conexion = $conexion;
    }

    public function getProductosCombo(
        int $id_combo
    ): array {

        $sql = "SELECT dc.*,
                       p.nombre
                FROM detalle_combo dc
                INNER JOIN productos p
                ON dc.id_producto = p.id_producto
                WHERE dc.id_combo = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id_combo);

        $stmt->execute();

        $resultado = $stmt->get_result();

        $datos = [];

        while($fila = $resultado->fetch_assoc()) {

            $datos[] = $fila;
        }

        return $datos;
    }
}