<?php

class PagoModel {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function getPagos(): array {
        $sql = "SELECT p.*, m.nombre AS metodo
                FROM pagos p
                INNER JOIN metodos_pago m ON p.id_metodo = m.id_metodo
                ORDER BY p.id_pago DESC";

        $res = $this->conexion->query($sql);

        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function getPago(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT * FROM pagos WHERE id_pago=? LIMIT 1");
        if(!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

public function crearPago(array $datos): bool {

    $stmt = $this->conexion->prepare("
        INSERT INTO pagos (id_venta, id_metodo, monto)
        VALUES (?, ?, ?)
    ");

    if (!$stmt) return false;

    $stmt->bind_param(
        "iid",
        $datos['id_venta'],
        $datos['id_metodo'],
        $datos['monto']
    );

    return $stmt->execute();
}
}