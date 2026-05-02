<?php

class ProductosModel {

    private $conexion;

    public function __construct($conexion) {

        $this->conexion = $conexion;
    }

    /**
     * LISTAR PRODUCTOS
     */
    public function getProductos(): array {

        $sql = "SELECT *
                FROM productos
                WHERE estado = 1
                ORDER BY id_producto DESC";

        $resultado = $this->conexion->query($sql);

        $productos = [];

        while($fila = $resultado->fetch_assoc()) {

            $productos[] = $fila;
        }

        return $productos;
    }

    /**
     * OBTENER PRODUCTO
     */
    public function getProducto(int $id): ?array {

        $sql = "SELECT *
                FROM productos
                WHERE id_producto = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if(!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc() ?: null;
    }

    /**
     * CREAR PRODUCTO
     */
    public function crearProducto(array $datos): bool {

        $sql = "INSERT INTO productos
                (
                    nombre,
                    descripcion,
                    precio,
                    stock,
                    estado
                )
                VALUES
                (?, ?, ?, ?, 1)";

        $stmt = $this->conexion->prepare($sql);

        if(!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssdi",
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            $datos['stock']
        );

        return $stmt->execute();
    }

    /**
     * ACTUALIZAR PRODUCTO
     */
    public function actualizarProducto(array $datos): bool {

        $sql = "UPDATE productos
                SET
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    stock = ?
                WHERE id_producto = ?";

        $stmt = $this->conexion->prepare($sql);

        if(!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssdii",
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            $datos['stock'],
            $datos['id_producto']
        );

        return $stmt->execute();
    }

    /**
     * ELIMINAR LOGICO
     */
    public function eliminarProducto(int $id): bool {

        $sql = "UPDATE productos
                SET estado = 0
                WHERE id_producto = ?";

        $stmt = $this->conexion->prepare($sql);

        if(!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}