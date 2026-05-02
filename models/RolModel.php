<?php

class RolModel {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function getRoles(): array {
        $sql = "SELECT * FROM roles ORDER BY id_rol DESC";
        $res = $this->conexion->query($sql);

        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function getRol(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT * FROM roles WHERE id_rol=? LIMIT 1");
        if(!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function crearRol(array $datos): bool {
        $stmt = $this->conexion->prepare("INSERT INTO roles (nombre) VALUES (?)");
        if(!$stmt) return false;

        $stmt->bind_param("s", $datos['nombre']);
        return $stmt->execute();
    }

    public function actualizarRol(array $datos, int $id): bool {
        $stmt = $this->conexion->prepare("UPDATE roles SET nombre=? WHERE id_rol=?");
        if(!$stmt) return false;

        $stmt->bind_param("si", $datos['nombre'], $id);
        return $stmt->execute();
    }

    public function eliminarRol(int $id): bool {
        $stmt = $this->conexion->prepare("DELETE FROM roles WHERE id_rol=?");
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}