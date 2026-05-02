<?php

class UsuarioModel {
    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function getUsuarios(): array {
        $sql = "SELECT u.*, r.nombre AS rol 
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                ORDER BY u.id_usuario DESC";

        $res = $this->conexion->query($sql);

        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        return $data;
    }

    public function getUsuario(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT * FROM usuarios WHERE id_usuario=? LIMIT 1");
        if(!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function crearUsuario(array $datos): bool {
        $stmt = $this->conexion->prepare("INSERT INTO usuarios (nombre, usuario, correo, contrasena, id_rol) VALUES (?, ?, ?, ?, ?)");
        if(!$stmt) return false;

        $stmt->bind_param("ssssi",
            $datos['nombre'],
            $datos['usuario'],
            $datos['correo'],
            $datos['contrasena'],
            $datos['id_rol']
        );

        return $stmt->execute();
    }

    public function actualizarUsuario(array $datos, int $id): bool {
        if(isset($datos['contrasena'])){
            $stmt = $this->conexion->prepare("UPDATE usuarios SET nombre=?, usuario=?, correo=?, contrasena=?, id_rol=? WHERE id_usuario=?");
            if(!$stmt) return false;

            $stmt->bind_param("ssssii",
                $datos['nombre'],
                $datos['usuario'],
                $datos['correo'],
                $datos['contrasena'],
                $datos['id_rol'],
                $id
            );
        } else {
            $stmt = $this->conexion->prepare("UPDATE usuarios SET nombre=?, usuario=?, correo=?, id_rol=? WHERE id_usuario=?");
            if(!$stmt) return false;

            $stmt->bind_param("sssii",
                $datos['nombre'],
                $datos['usuario'],
                $datos['correo'],
                $datos['id_rol'],
                $id
            );
        }

        return $stmt->execute();
    }

    public function eliminarUsuario(int $id): bool {
        $stmt = $this->conexion->prepare("DELETE FROM usuarios WHERE id_usuario=?");
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}