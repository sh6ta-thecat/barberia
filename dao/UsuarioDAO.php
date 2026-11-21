<?php
/**
 * dao/UsuarioDAO.php
 * Acceso a datos + reglas de negocio de usuarios (admin, barbero, cliente).
 */
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::get();
    }

    // ---------------------------------------------------------
    // Reglas de negocio
    // ---------------------------------------------------------

    /** Email único en todo el sistema. */
    public function existeEmail(string $email): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM usuario WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return (bool)$stmt->fetchColumn();
    }

    /** Teléfono único (anti-citas falsas). */
    public function existeTelefono(string $telefono): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM usuario WHERE telefono = ? LIMIT 1");
        $stmt->execute([$telefono]);
        return (bool)$stmt->fetchColumn();
    }

    /**
     * Crea un usuario. El hash de la contraseña se genera AQUÍ.
     * Devuelve el id insertado.
     */
    public function crear(
        string $nombre,
        string $email,
        ?string $telefono,
        string $password,
        string $rol = 'cliente'
    ): int {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare(
            "INSERT INTO usuario (nombre, email, telefono, password_hash, rol)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$nombre, $email, $telefono, $hash, $rol]);
        return (int)$this->pdo->lastInsertId();
    }

    // ---------------------------------------------------------
    // Consultas
    // ---------------------------------------------------------

    public function buscarPorEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM usuario WHERE email = ? AND activo = 1 LIMIT 1"
        );
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function buscarPorId(int $id): ?Usuario
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuario WHERE id_usuario = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? Usuario::fromArray($row) : null;
    }

    public function listarPorRol(string $rol): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id_usuario, nombre, email, telefono, activo, fecha_registro
             FROM usuario WHERE rol = ? ORDER BY nombre"
        );
        $stmt->execute([$rol]);
        return $stmt->fetchAll();
    }

    public function actualizar(int $id, string $nombre, string $email, ?string $telefono): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE usuario SET nombre = ?, email = ?, telefono = ? WHERE id_usuario = ?"
        );
        return $stmt->execute([$nombre, $email, $telefono, $id]);
    }

    public function cambiarPassword(int $id, string $nueva): bool
    {
        $hash = password_hash($nueva, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE usuario SET password_hash = ? WHERE id_usuario = ?");
        return $stmt->execute([$hash, $id]);
    }

    /** Baja lógica: no se borra el historial de citas. */
    public function desactivar(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE usuario SET activo = 0 WHERE id_usuario = ?");
        return $stmt->execute([$id]);
    }

    public function activar(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE usuario SET activo = 1 WHERE id_usuario = ?");
        return $stmt->execute([$id]);
    }
}