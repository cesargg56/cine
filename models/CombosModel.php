
<?php

class CombosModel {

    private $conexion;

    public function __construct($conexion) {

        $this->conexion = $conexion;
    }

    public function getCombos(): array {

        $sql = "SELECT *
                FROM combos
                WHERE estado = 1";

        $resultado = $this->conexion->query($sql);

        $datos = [];

        while($fila = $resultado->fetch_assoc()) {

            $datos[] = $fila;
        }

        return $datos;
    }

    public function getCombo(int $id): ?array {

        $sql = "SELECT *
                FROM combos
                WHERE id_combo = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc() ?: null;
    }

    public function crearCombo(array $datos): bool {

        $sql = "INSERT INTO combos
                (
                    nombre,
                    descripcion,
                    precio
                )
                VALUES (?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "ssd",
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio']
        );

        return $stmt->execute();
    }

    public function actualizarCombo(
        array $datos
    ): bool {

        $sql = "UPDATE combos
                SET nombre = ?,
                    descripcion = ?,
                    precio = ?
                WHERE id_combo = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "ssdi",
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            $datos['id_combo']
        );

        return $stmt->execute();
    }

    public function eliminarCombo(
        int $id
    ): bool {

        $sql = "UPDATE combos
                SET estado = 0
                WHERE id_combo = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}