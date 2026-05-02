<?php

class ClienteModel {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function getClientes(): array {
        $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
        $res = $this->conexion->query($sql);

        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function getCliente(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT * FROM clientes WHERE id_cliente=? LIMIT 1");
        if(!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function crearCliente(array $datos): bool {
        $stmt = $this->conexion->prepare("INSERT INTO clientes (nombre, telefono, correo) VALUES (?, ?, ?)");
        if(!$stmt) return false;

        $stmt->bind_param("sss",
            $datos['nombre'],
            $datos['telefono'],
            $datos['correo']
        );

        return $stmt->execute();
    }

    public function actualizarCliente(array $datos, int $id): bool {
        $stmt = $this->conexion->prepare("UPDATE clientes SET nombre=?, telefono=?, correo=? WHERE id_cliente=?");
        if(!$stmt) return false;

        $stmt->bind_param("sssi",
            $datos['nombre'],
            $datos['telefono'],
            $datos['correo'],
            $id
        );

        return $stmt->execute();
    }

    public function eliminarCliente(int $id): bool {
        $stmt = $this->conexion->prepare("DELETE FROM clientes WHERE id_cliente=?");
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}