<?php

class MetodosPagoModel {

    private $conexion;

    public function __construct($conexion) {

        $this->conexion = $conexion;
    }

    /**
     * LISTAR
     */
    public function getMetodos(): array {

        $sql = "SELECT *
                FROM metodos_pago
                ORDER BY id_metodo DESC";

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
    public function getMetodo(
        int $id
    ): ?array {

        $sql = "SELECT *
                FROM metodos_pago
                WHERE id_metodo = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc() ?: null;
    }

    /**
     * CREAR
     */
    public function crearMetodo(
        array $datos
    ): bool {

        $sql = "INSERT INTO metodos_pago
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
    public function actualizarMetodo(
        array $datos
    ): bool {

        $sql = "UPDATE metodos_pago
                SET nombre = ?
                WHERE id_metodo = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "si",
            $datos['nombre'],
            $datos['id_metodo']
        );

        return $stmt->execute();
    }

    /**
     * ELIMINAR
     */
    public function eliminarMetodo(
        int $id
    ): bool {

        $sql = "DELETE FROM metodos_pago
                WHERE id_metodo = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}