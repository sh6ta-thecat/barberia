<?php
/**
 * dao/BarberoDAO.php
 * Perfil extendido de barberos + sus horarios.
 */
require_once __DIR__ . '/../config/conexion.php';

class BarberoDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::get();
    }

    /** Lista barberos activos con datos de usuario. */
    public function listarActivos(): array
    {
        $sql = "SELECT b.id_barbero, b.id_usuario, b.especialidad, b.foto, b.bio,
                       u.nombre, u.email, u.telefono
                FROM barbero b
                INNER JOIN usuario u ON u.id_usuario = b.id_usuario
                WHERE u.activo = 1
                ORDER BY u.nombre";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarPorId(int $idBarbero): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT b.*, u.nombre, u.email, u.telefono, u.activo
             FROM barbero b
             INNER JOIN usuario u ON u.id_usuario = b.id_usuario
             WHERE b.id_barbero = ? LIMIT 1"
        );
        $stmt->execute([$idBarbero]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Crea un usuario con rol 'barbero' + su fila en barbero.
     * Todo en una transacción: si falla el perfil, no queda el usuario huérfano.
     */
    public function crear(
        string $nombre,
        string $email,
        ?string $telefono,
        string $password,
        ?string $especialidad = null,
        ?string $bio = null
    ): array {
        try {
            $this->pdo->beginTransaction();

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare(
                "INSERT INTO usuario (nombre, email, telefono, password_hash, rol)
                 VALUES (?, ?, ?, ?, 'barbero')"
            );
            $stmt->execute([$nombre, $email, $telefono, $hash]);
            $idUsuario = (int)$this->pdo->lastInsertId();

            $stmt = $this->pdo->prepare(
                "INSERT INTO barbero (id_usuario, especialidad, bio) VALUES (?, ?, ?)"
            );
            $stmt->execute([$idUsuario, $especialidad, $bio]);
            $idBarbero = (int)$this->pdo->lastInsertId();

            $this->pdo->commit();
            return ['exito' => true, 'id_barbero' => $idBarbero, 'id_usuario' => $idUsuario];
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            return ['exito' => false, 'msg' => 'No se pudo crear el barbero: ' . $e->getMessage()];
        }
    }

    public function actualizarPerfil(
        int $idBarbero,
        ?string $especialidad,
        ?string $bio,
        ?string $foto = null
    ): bool {
        $sql = "UPDATE barbero SET especialidad = ?, bio = ?";
        $params = [$especialidad, $bio];
        if ($foto !== null) {
            $sql .= ", foto = ?";
            $params[] = $foto;
        }
        $sql .= " WHERE id_barbero = ?";
        $params[] = $idBarbero;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /** Horario semanal del barbero (0=Dom ... 6=Sáb). */
    public function obtenerHorario(int $idBarbero): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT dia_semana, hora_inicio, hora_fin
             FROM horario_barbero WHERE id_barbero = ? ORDER BY dia_semana"
        );
        $stmt->execute([$idBarbero]);
        return $stmt->fetchAll();
    }

    /** Devuelve true si ese día de la semana el barbero trabaja. */
    public function trabajaEseDia(int $idBarbero, int $diaSemana): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT 1 FROM horario_barbero
             WHERE id_barbero = ? AND dia_semana = ? LIMIT 1"
        );
        $stmt->execute([$idBarbero, $diaSemana]);
        return (bool)$stmt->fetchColumn();
    }
}