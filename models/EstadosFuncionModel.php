<?php

class EstadosFuncionModel {

    private $conexion;

    public function __construct($conexion) {

        $this->conexion = $conexion;
    }

    /**
     * LISTAR
     */
    public function getEstados(): array {

        $sql = "SELECT *
                FROM estados_funcion
                ORDER BY id_estado_funcion ASC";

        $resultado = $this->conexion->query($sql);

        $datos = [];

        while($fila = $resultado->fetch_assoc()) {

            $datos[] = $fila;
        }

        return $datos;
    }

    /**
     * OBTENER UNO
     */
    public function getEstado(
        int $id
    ): ?array {

        $sql = "SELECT *
                FROM estados_funcion
                WHERE id_estado_funcion = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc() ?: null;
    }

    /**
     * CREAR
     */
    public function crearEstado(
        array $datos
    ): bool {

        $sql = "INSERT INTO estados_funcion
                (
                    nombre
                )
                VALUES (?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "s",
            $datos['nombre']
        );

        return $stmt->execute();
    }

    /**
     * ACTUALIZAR
     */
    public function actualizarEstado(
        array $datos
    ): bool {

        $sql = "UPDATE estados_funcion
                SET nombre = ?
                WHERE id_estado_funcion = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "si",
            $datos['nombre'],
            $datos['id_estado_funcion']
        );

        return $stmt->execute();
    }

    /**
     * ELIMINAR
     */
    public function eliminarEstado(
        int $id
    ): bool {

        $sql = "DELETE FROM estados_funcion
                WHERE id_estado_funcion = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}