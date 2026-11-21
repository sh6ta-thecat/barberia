<?php
/**
 * dao/BloqueoDAO.php
 * Vacaciones, días libres y permisos del barbero.
 */
require_once __DIR__ . '/../config/conexion.php';

class BloqueoDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::get();
    }

    public function listarPorBarbero(int $idBarbero): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM bloqueo_barbero
             WHERE id_barbero = ? ORDER BY fecha_inicio DESC"
        );
        $stmt->execute([$idBarbero]);
        return $stmt->fetchAll();
    }

    /** Crea un bloqueo validando que fecha_fin > fecha_inicio. */
    public function crear(
        int $idBarbero,
        string $fechaInicio,
        string $fechaFin,
        ?string $motivo = null
    ): array {
        if (strtotime($fechaFin) <= strtotime($fechaInicio)) {
            return ['exito' => false, 'msg' => 'La fecha fin debe ser posterior a la inicio'];
        }
        $stmt = $this->pdo->prepare(
            "INSERT INTO bloqueo_barbero (id_barbero, fecha_inicio, fecha_fin, motivo)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$idBarbero, $fechaInicio, $fechaFin, $motivo]);
        return ['exito' => true, 'id_bloqueo' => (int)$this->pdo->lastInsertId()];
    }

    public function eliminar(int $idBloqueo): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM bloqueo_barbero WHERE id_bloqueo = ?");
        return $stmt->execute([$idBloqueo]);
    }
}