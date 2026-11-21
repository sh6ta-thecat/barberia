<?php
/**
 * dao/HorarioDAO.php
 * Reglas de negocio de disponibilidad horaria:
 *  - Horario semanal del barbero
 *  - Descanso diario
 *  - Bloqueos (vacaciones)
 *  - Citas existentes
 *  - Cálculo de slots disponibles
 */
require_once __DIR__ . '/../config/conexion.php';

class HorarioDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::get();
    }

    // ---------------------------------------------------------
    // CRUD de horario semanal
    // ---------------------------------------------------------

    public function listarPorBarbero(int $idBarbero): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM horario_barbero WHERE id_barbero = ? ORDER BY dia_semana"
        );
        $stmt->execute([$idBarbero]);
        return $stmt->fetchAll();
    }

    /** Reemplaza todo el horario semanal del barbero (transacción). */
    public function reemplazarHorario(int $idBarbero, array $bloques): bool
    {
        try {
            $this->pdo->beginTransaction();
            $del = $this->pdo->prepare("DELETE FROM horario_barbero WHERE id_barbero = ?");
            $del->execute([$idBarbero]);

            $ins = $this->pdo->prepare(
                "INSERT INTO horario_barbero (id_barbero, dia_semana, hora_inicio, hora_fin)
                 VALUES (?, ?, ?, ?)"
            );
            foreach ($bloques as $b) {
                $ins->execute([
                    $idBarbero,
                    (int)$b['dia_semana'],
                    $b['hora_inicio'],
                    $b['hora_fin'],
                ]);
            }
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    // ---------------------------------------------------------
    // Reglas de disponibilidad
    // ---------------------------------------------------------

    /** ¿Ese día de la semana el barbero tiene horario? */
    public function diaLaborable(int $idBarbero, int $diaSemana): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT 1 FROM horario_barbero
             WHERE id_barbero = ? AND dia_semana = ? LIMIT 1"
        );
        $stmt->execute([$idBarbero, $diaSemana]);
        return (bool)$stmt->fetchColumn();
    }

    /** Rango de trabajo del barbero para un día concreto (o null si no trabaja). */
    public function rangoDelDia(int $idBarbero, string $fecha): ?array
    {
        $dia = (int)date('w', strtotime($fecha)); // 0=Dom ... 6=Sáb
        $stmt = $this->pdo->prepare(
            "SELECT hora_inicio, hora_fin FROM horario_barbero
             WHERE id_barbero = ? AND dia_semana = ? LIMIT 1"
        );
        $stmt->execute([$idBarbero, $dia]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** ¿El barbero está bloqueado (vacaciones) en ese rango? */
    public function estaBloqueado(int $idBarbero, string $desde, string $hasta): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT 1 FROM bloqueo_barbero
             WHERE id_barbero = ?
               AND fecha_inicio < ?
               AND fecha_fin    > ?
             LIMIT 1"
        );
        $stmt->execute([$idBarbero, $hasta, $desde]);
        return (bool)$stmt->fetchColumn();
    }

    /** Citas activas del barbero en una fecha, con rango [inicio, fin]. */
    public function citasDelDia(int $idBarbero, string $fecha): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT hora_inicio, hora_fin FROM cita
             WHERE id_barbero = ?
               AND fecha = ?
               AND estado IN ('pendiente','confirmada')"
        );
        $stmt->execute([$idBarbero, $fecha]);
        return $stmt->fetchAll();
    }

    /**
     * Núcleo del sistema: devuelve los horarios libres (HH:MM) para un
     * barbero, una fecha y una duración determinada.
     *
     * Reglas aplicadas:
     *  1. Debe ser día laborable del barbero.
     *  2. Debe existir rango de trabajo para ese día.
     *  3. No debe estar bloqueado en ese instante.
     *  4. Se excluye el descanso diario (13:00–14:00 por defecto).
     *  5. Se excluyen solapamientos con citas activas.
     *  6. No se ofrecen horarios en el pasado (si es hoy).
     *  7. No se ofrecen horarios con menos de ANTICIPACION_MIN_MINUTOS.
     */
    public function calcularSlotsDisponibles(
        int $idBarbero,
        string $fecha,
        int $duracionMin
    ): array {
        $duracionMin = max(5, $duracionMin);

        $rango = $this->rangoDelDia($idBarbero, $fecha);
        if (!$rango) return [];

        $inicioDia = strtotime("$fecha " . $rango['hora_inicio']);
        $finDia    = strtotime("$fecha " . $rango['hora_fin']);

        $slots = [];
        $paso  = SLOT_MINUTOS * 60;

        // Citas ocupadas del día como rangos [inicio, fin]
        $ocupados = [];
        foreach ($this->citasDelDia($idBarbero, $fecha) as $c) {
            $ocupados[] = [
                strtotime("$fecha " . $c['hora_inicio']),
                strtotime("$fecha " . $c['hora_fin']),
            ];
        }

        // Descanso diario como rango ocupado
        $descansoIni = strtotime("$fecha " . DESCANSO_INICIO);
        $descansoFin = strtotime("$fecha " . DESCANSO_FIN);
        $ocupados[] = [$descansoIni, $descansoFin];

        $ahora = time();
        $minAnticipacion = $ahora + (ANTICIPACION_MIN_MINUTOS * 60);

        for ($t = $inicioDia; $t + ($duracionMin * 60) <= $finDia; $t += $paso) {
            $slotIni = $t;
            $slotFin = $t + ($duracionMin * 60);

            // Regla 6 y 7: no pasado, con anticipación mínima
            if ($slotIni < $minAnticipacion) continue;

            // Regla 5 + descanso: solapamiento
            $choca = false;
            foreach ($ocupados as [$ini, $fin]) {
                if ($slotIni < $fin && $slotFin > $ini) { $choca = true; break; }
            }
            if ($choca) continue;

            // Regla 3: bloqueo puntual en ese rango
            $desde = date('Y-m-d H:i:s', $slotIni);
            $hasta = date('Y-m-d H:i:s', $slotFin);
            if ($this->estaBloqueado($idBarbero, $desde, $hasta)) continue;

            $slots[] = date('H:i', $slotIni);
        }

        return $slots;
    }
}