<?php

class SalaModel {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function getSalas(): array {
        $sql = "SELECT * FROM salas ORDER BY id_sala DESC";
        $res = $this->conexion->query($sql);

        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function getSala(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT * FROM salas WHERE id_sala=? LIMIT 1");
        if(!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function crearSala(array $datos): bool {
        $stmt = $this->conexion->prepare("INSERT INTO salas (numero_sala, capacidad, tipo) VALUES (?, ?, ?)");
        if(!$stmt) return false;

        $stmt->bind_param("iis",
            $datos['numero_sala'],
            $datos['capacidad'],
            $datos['tipo']
        );

        return $stmt->execute();
    }

    public function actualizarSala(array $datos, int $id): bool {
        $stmt = $this->conexion->prepare("UPDATE salas SET numero_sala=?, capacidad=?, tipo=? WHERE id_sala=?");
        if(!$stmt) return false;

        $stmt->bind_param("iisi",
            $datos['numero_sala'],
            $datos['capacidad'],
            $datos['tipo'],
            $id
        );

        return $stmt->execute();
    }

    public function eliminarSala(int $id): bool {
        $stmt = $this->conexion->prepare("DELETE FROM salas WHERE id_sala=?");
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}