<?php

class PeliculaModel {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function getPeliculas(): array {
        $sql = "SELECT * FROM peliculas ORDER BY id_pelicula DESC";
        $resultado = $this->conexion->query($sql);

        $data = [];
        while ($fila = $resultado->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function getPelicula(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT * FROM peliculas WHERE id_pelicula = ? LIMIT 1");
        if(!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function crearPelicula(array $datos): bool {
        $stmt = $this->conexion->prepare("INSERT INTO peliculas (titulo, genero, duracion, clasificacion, fecha_estreno) VALUES (?, ?, ?, ?, ?)");
        if(!$stmt) return false;

        $stmt->bind_param("ssiss",
            $datos['titulo'],
            $datos['genero'],
            $datos['duracion'],
            $datos['clasificacion'],
            $datos['fecha_estreno']
        );

        return $stmt->execute();
    }

    public function actualizarPelicula(array $datos, int $id): bool {
        $stmt = $this->conexion->prepare("UPDATE peliculas SET titulo=?, genero=?, duracion=?, clasificacion=?, fecha_estreno=? WHERE id_pelicula=?");
        if(!$stmt) return false;

        $stmt->bind_param("ssissi",
            $datos['titulo'],
            $datos['genero'],
            $datos['duracion'],
            $datos['clasificacion'],
            $datos['fecha_estreno'],
            $id
        );

        return $stmt->execute();
    }

    public function eliminarPelicula(int $id): bool {
        $stmt = $this->conexion->prepare("DELETE FROM peliculas WHERE id_pelicula=?");
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}