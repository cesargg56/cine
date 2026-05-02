<?php

class FuncionModel {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function getFunciones(): array {
        $sql = "SELECT f.*, p.titulo, s.numero_sala 
                FROM funciones f
                INNER JOIN peliculas p ON f.id_pelicula = p.id_pelicula
                INNER JOIN salas s ON f.id_sala = s.id_sala
                ORDER BY f.fecha DESC, f.hora DESC";

        $res = $this->conexion->query($sql);

        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function getFuncion(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT * FROM funciones WHERE id_funcion=? LIMIT 1");
        if(!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

public function crearFuncion(array $datos): bool {
    $stmt = $this->conexion->prepare("
        INSERT INTO funciones 
        (id_pelicula, id_sala, fecha, hora, precio, id_estado_funcion) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if(!$stmt) return false;

    $stmt->bind_param(
        "iissdi",
        $datos['id_pelicula'],
        $datos['id_sala'],
        $datos['fecha'],
        $datos['hora'],
        $datos['precio'],
        $datos['id_estado_funcion']
    );

    return $stmt->execute();
}

public function actualizarFuncion(array $datos, int $id): bool {
    $stmt = $this->conexion->prepare("
        UPDATE funciones 
        SET id_pelicula=?, id_sala=?, fecha=?, hora=?, precio=?, id_estado_funcion=? 
        WHERE id_funcion=?
    ");

    if(!$stmt) return false;

    $stmt->bind_param(
        "iissdii",
        $datos['id_pelicula'],
        $datos['id_sala'],
        $datos['fecha'],
        $datos['hora'],
        $datos['precio'],
        $datos['id_estado_funcion'],
        $id
    );

    return $stmt->execute();
}

    public function eliminarFuncion(int $id): bool {
        $stmt = $this->conexion->prepare("DELETE FROM funciones WHERE id_funcion=?");
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}