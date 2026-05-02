<?php

class AuthModel {

    private $conexion;

    public function __construct($conexion) {

        $this->conexion = $conexion;
    }

    /**
     * LOGIN
     */
    public function login(string $usuario, string $password): ?array {

        $sql = "SELECT *
                FROM usuarios
                WHERE usuario = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $usuario);

        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 0) {
            return null;
        }

        $user = $resultado->fetch_assoc();

        // VALIDAR PASSWORD HASH
        if (password_verify($password, $user['password'])) {

            return $user;
        }

        return null;
    }

    /**
     * REGISTRAR
     */
    public function registrar(array $datos): bool {

        // ENCRIPTAR PASSWORD
        $passwordHash = password_hash(
            $datos['password'],
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO usuarios
                (
                    nombre,
                    usuario,
                    correo,
                    password,
                    id_rol
                )
                VALUES
                (?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssssi",
            $datos['nombre'],
            $datos['usuario'],
            $datos['correo'],
            $passwordHash,
            $datos['id_rol']
        );

        return $stmt->execute();
    }
}