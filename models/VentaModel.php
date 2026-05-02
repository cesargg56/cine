<?php

class VentaModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /**
     * CREAR VENTA
     */
    public function crearVenta(array $data): int|false {

        $sql = "INSERT INTO ventas
                (id_cliente, id_usuario, total)
                VALUES (?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "iid",
            $data['id_cliente'],
            $data['id_usuario'],
            $data['total']
        );

        if ($stmt->execute()) {
            return $stmt->insert_id;
        }

        return false;
    }

    /**
     * LISTAR VENTAS (CON CLIENTE Y USUARIO)
     */
    public function getVentas(): array {

        $sql = "SELECT 
                    v.*,
                    c.nombre AS cliente,
                    u.nombre AS usuario
                FROM ventas v
                LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
                LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
                ORDER BY v.id_venta DESC";

        $result = $this->conexion->query($sql);

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    /**
     * OBTENER UNA VENTA POR ID
     */
public function getVentaById(int $id): ?array {

    $sql = "SELECT 
                v.*,
                c.nombre AS cliente,
                u.nombre AS usuario
            FROM ventas v
            LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
            LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
            WHERE v.id_venta = ?";

    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc() ?: null;
}
}