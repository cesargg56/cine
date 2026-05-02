<?php

class BoletosModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /**
     * CREAR BOLETO
     */
    public function crearBoleto(array $datos): bool {

        $sql = "INSERT INTO boletos
                (
                    id_venta,
                    id_funcion,
                    id_asiento,
                    id_estado_boleto,
                    precio
                )
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "iiiid",
            $datos['id_venta'],
            $datos['id_funcion'],
            $datos['id_asiento'],
            $datos['id_estado_boleto'],
            $datos['precio']
        );

        return $stmt->execute();
    }

    /**
     * OBTENER TODOS
     */
    public function getBoletos(): array {

        $sql = "SELECT
                    b.id_boleto,
                    b.id_venta,
                    p.titulo,
                    a.numero,
                    eb.nombre AS estado,
                    b.precio,
                    b.fecha_compra
                FROM boletos b

                INNER JOIN funciones f
                    ON b.id_funcion = f.id_funcion

                INNER JOIN peliculas p
                    ON f.id_pelicula = p.id_pelicula

                INNER JOIN asientos a
                    ON b.id_asiento = a.id_asiento

                INNER JOIN estados_boleto eb
                    ON b.id_estado_boleto = eb.id_estado_boleto

                ORDER BY b.id_boleto DESC";

        $resultado = $this->conexion->query($sql);

        $datos = [];

        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        return $datos;
    }

    /**
     * OBTENER UNO
     */
    public function getBoleto(int $id): ?array {

        $sql = "SELECT
                    b.*,
                    p.titulo,
                    a.numero,
                    eb.nombre AS estado
                FROM boletos b

                INNER JOIN funciones f
                    ON b.id_funcion = f.id_funcion

                INNER JOIN peliculas p
                    ON f.id_pelicula = p.id_pelicula

                INNER JOIN asientos a
                    ON b.id_asiento = a.id_asiento

                INNER JOIN estados_boleto eb
                    ON b.id_estado_boleto = eb.id_estado_boleto

                WHERE b.id_boleto = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc() ?: null;
    }

    /**
     * VALIDAR ASIENTO OCUPADO
     */
    public function asientoOcupado(int $id_funcion, int $id_asiento): bool {

        $sql = "SELECT 1 
                FROM boletos 
                WHERE id_funcion = ? 
                AND id_asiento = ?
                AND id_estado_boleto != 3"; // ❗ ignora cancelados

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("ii", $id_funcion, $id_asiento);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }

    /**
     * CANCELAR
     */
    public function cancelarBoleto(int $id): bool {

        $sql = "UPDATE boletos
                SET id_estado_boleto = 3
                WHERE id_boleto = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}