<?php

class AsientoModel {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function getAsientos(): array {
        $sql = "SELECT a.*, s.numero_sala 
                FROM asientos a
                INNER JOIN salas s ON a.id_sala = s.id_sala
                ORDER BY a.id_asiento DESC";

        $res = $this->conexion->query($sql);

        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function getAsiento(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT * FROM asientos WHERE id_asiento=? LIMIT 1");
        if(!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function getAsientosPorFuncion(int $id_funcion): array {
        $sql = "SELECT a.*, 
                CASE 
                    WHEN b.id_boleto IS NULL THEN 'Disponible'
                    ELSE 'Ocupado'
                END AS estado
                FROM asientos a
                LEFT JOIN boletos b 
                    ON a.id_asiento = b.id_asiento 
                    AND b.id_funcion = ?
                ORDER BY a.numero ASC";

        $stmt = $this->conexion->prepare($sql);
        if(!$stmt) return [];

        $stmt->bind_param("i", $id_funcion);
        $stmt->execute();

        $res = $stmt->get_result();

        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function crearAsiento(array $datos): bool {
        $stmt = $this->conexion->prepare("INSERT INTO asientos (id_sala, numero) VALUES (?, ?)");
        if(!$stmt) return false;

        $stmt->bind_param("is",
            $datos['id_sala'],
            $datos['numero']
        );

        return $stmt->execute();
    }

    public function actualizarAsiento(array $datos, int $id): bool {
        $stmt = $this->conexion->prepare("UPDATE asientos SET id_sala=?, numero=? WHERE id_asiento=?");
        if(!$stmt) return false;

        $stmt->bind_param("isi",
            $datos['id_sala'],
            $datos['numero'],
            $id
        );

        return $stmt->execute();
    }

    public function eliminarAsiento(int $id): bool {
        $stmt = $this->conexion->prepare("DELETE FROM asientos WHERE id_asiento=?");
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}