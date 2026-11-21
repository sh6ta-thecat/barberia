<?php
/**
 * dao/CitaDAO.php
 * Reglas de negocio de las citas:
 *  - Límite de citas activas por cliente
 *  - Conflicto de horario por barbero
 *  - Bloqueos
 *  - Creación transaccional con detalle N:M
 *  - Cambio de estado controlado
 */
require_once __DIR__ . '/../config/conexion.php';

class CitaDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::get();
    }

    // ---------------------------------------------------------
    // Reglas de negocio
    // ---------------------------------------------------------

    /** Regla anti-spam: límite de citas activas futuras por cliente. */
    public function contarCitasActivas(int $idCliente): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM cita
             WHERE id_cliente = ?
               AND estado IN ('pendiente','confirmada')
               AND fecha >= CURDATE()"
        );
        $stmt->execute([$idCliente]);
        return (int)$stmt->fetchColumn();
    }

    /** Regla de solapamiento para un barbero. */
    public function hayConflicto(
        int $idBarbero,
        string $fecha,
        string $horaInicio,
        string $horaFin
    ): bool {
        $stmt = $this->pdo->prepare(
            "SELECT 1 FROM cita
             WHERE id_barbero = ?
               AND fecha = ?
               AND estado IN ('pendiente','confirmada')
               AND hora_inicio < ?
               AND hora_fin    > ?
             LIMIT 1"
        );
        $stmt->execute([$idBarbero, $fecha, $horaFin, $horaInicio]);
        return (bool)$stmt->fetchColumn();
    }

    /** Regla de bloqueo (vacaciones) para un instante concreto. */
    public function barberoBloqueado(int $idBarbero, string $desde, string $hasta): bool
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

    /**
     * Crea una cita aplicando TODAS las reglas.
     * Devuelve ['exito'=>bool, 'id_cita'=>int, 'msg'=>string].
     */
    public function crear(
        int $idCliente,
        int $idBarbero,
        array $idsServicios,
        string $fecha,
        string $horaInicio,
        int $duracionTotal
    ): array {
        if (empty($idsServicios)) {
            return ['exito' => false, 'msg' => 'Debes seleccionar al menos un servicio'];
        }

        if ($this->contarCitasActivas($idCliente) >= LIMITE_CITAS_ACTIVAS) {
            return ['exito' => false, 'msg' => 'Has alcanzado el límite de citas activas'];
        }

        $horaFin = date('H:i:s', strtotime("$horaInicio +$duracionTotal minutes"));

        if ($this->hayConflicto($idBarbero, $fecha, $horaInicio, $horaFin)) {
            return ['exito' => false, 'msg' => 'El barbero ya tiene una cita en ese horario'];
        }

        $desde = "$fecha $horaInicio";
        $hasta = "$fecha $horaFin";
        if ($this->barberoBloqueado($idBarbero, $desde, $hasta)) {
            return ['exito' => false, 'msg' => 'El barbero no está disponible ese día'];
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare(
                "INSERT INTO cita (id_cliente, id_barbero, fecha, hora_inicio, hora_fin, estado)
                 VALUES (?, ?, ?, ?, ?, 'pendiente')"
            );
            $stmt->execute([$idCliente, $idBarbero, $fecha, $horaInicio, $horaFin]);
            $idCita = (int)$this->pdo->lastInsertId();

            $precioStmt = $this->pdo->prepare(
                "SELECT precio FROM servicio WHERE id_servicio = ?"
            );
            $detStmt = $this->pdo->prepare(
                "INSERT INTO cita_servicio (id_cita, id_servicio, precio_aplicado)
                 VALUES (?, ?, ?)"
            );

            foreach ($idsServicios as $idServ) {
                $precioStmt->execute([(int)$idServ]);
                $precio = $precioStmt->fetchColumn();
                if ($precio === false) {
                    throw new RuntimeException("Servicio $idServ no existe");
                }
                $detStmt->execute([$idCita, (int)$idServ, $precio]);
            }

            $this->pdo->commit();
            return ['exito' => true, 'id_cita' => $idCita];
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            return ['exito' => false, 'msg' => 'No se pudo guardar la cita. Intenta nuevamente.'];
        }
    }

    // ---------------------------------------------------------
    // Consultas
    // ---------------------------------------------------------

    /** Citas de un cliente (con servicios concatenados). */
    public function citasDeCliente(int $idCliente): array
    {
        $sql = "SELECT c.*, u.nombre AS barbero_nombre,
                       GROUP_CONCAT(s.nombre SEPARATOR ', ') AS servicios,
                       SUM(cs.precio_aplicado) AS total
                FROM cita c
                INNER JOIN barbero b ON b.id_barbero = c.id_barbero
                INNER JOIN usuario u ON u.id_usuario = b.id_usuario
                LEFT JOIN cita_servicio cs ON cs.id_cita = c.id_cita
                LEFT JOIN servicio s ON s.id_servicio = cs.id_servicio
                WHERE c.id_cliente = ?
                GROUP BY c.id_cita
                ORDER BY c.fecha DESC, c.hora_inicio DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$idCliente]);
        return $stmt->fetchAll();
    }

    /** Agenda de un barbero para un día. */
    public function agendaBarbero(int $idBarbero, string $fecha): array
    {
        $sql = "SELECT c.*, u.nombre AS cliente_nombre, u.telefono AS cliente_telefono,
                       GROUP_CONCAT(s.nombre SEPARATOR ', ') AS servicios
                FROM cita c
                INNER JOIN usuario u ON u.id_usuario = c.id_cliente
                LEFT JOIN cita_servicio cs ON cs.id_cita = c.id_cita
                LEFT JOIN servicio s ON s.id_servicio = cs.id_servicio
                WHERE c.id_barbero = ? AND c.fecha = ?
                GROUP BY c.id_cita
                ORDER BY c.hora_inicio";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$idBarbero, $fecha]);
        return $stmt->fetchAll();
    }

    /** Listado global con filtros para el admin. */
    public function listarConFiltros(
        ?string $fecha = null,
        ?string $estado = null,
        ?int $idBarbero = null,
        ?int $idCliente = null
    ): array {
        $sql = "SELECT c.*, u.nombre AS cliente_nombre, ub.nombre AS barbero_nombre,
                       GROUP_CONCAT(s.nombre SEPARATOR ', ') AS servicios
                FROM cita c
                INNER JOIN usuario u  ON u.id_usuario = c.id_cliente
                INNER JOIN barbero b  ON b.id_barbero = c.id_barbero
                INNER JOIN usuario ub ON ub.id_usuario = b.id_usuario
                LEFT JOIN cita_servicio cs ON cs.id_cita = c.id_cita
                LEFT JOIN servicio s ON s.id_servicio = cs.id_servicio
                WHERE 1=1";
        $params = [];

        if ($fecha)     { $sql .= " AND c.fecha = ?";        $params[] = $fecha; }
        if ($estado)    { $sql .= " AND c.estado = ?";       $params[] = $estado; }
        if ($idBarbero) { $sql .= " AND c.id_barbero = ?";   $params[] = $idBarbero; }
        if ($idCliente) { $sql .= " AND c.id_cliente = ?";   $params[] = $idCliente; }

        $sql .= " GROUP BY c.id_cita ORDER BY c.fecha DESC, c.hora_inicio DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM cita WHERE id_cita = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // ---------------------------------------------------------
    // Cambio de estado (con reglas)
    // ---------------------------------------------------------

    /**
     * Cambia el estado de una cita validando transiciones permitidas.
     *  - cliente  → solo puede cancelar sus propias citas, hasta X min antes.
     *  - barbero  → puede marcar atendida / no_asistio / confirmada.
     *  - admin    → cualquier transición válida.
     */
    public function cambiarEstado(
        int $idCita,
        string $nuevoEstado,
        string $rolActor,
        ?int $idActor = null
    ): array {
        if (!in_array($nuevoEstado, ESTADOS_CITA, true)) {
            return ['exito' => false, 'msg' => 'Estado inválido'];
        }

        $cita = $this->buscarPorId($idCita);
        if (!$cita) return ['exito' => false, 'msg' => 'Cita no encontrada'];

        // Cliente: solo puede cancelar las suyas y con antelación mínima
        if ($rolActor === 'cliente') {
            if ($idActor !== (int)$cita['id_cliente']) {
                return ['exito' => false, 'msg' => MSG_NO_AUTORIZADO];
            }
            if ($nuevoEstado !== 'cancelada') {
                return ['exito' => false, 'msg' => 'Solo puedes cancelar tu cita'];
            }
            $inicio = strtotime($cita['fecha'] . ' ' . $cita['hora_inicio']);
            if ($inicio - time() < CANCELACION_MIN_MINUTOS * 60) {
                return ['exito' => false, 'msg' => 'Ya no puedes cancelar (tiempo mínimo excedido)'];
            }
        }

        // No re-abrir citas ya cerradas
        if (in_array($cita['estado'], ['cancelada', 'atendida', 'no_asistio'], true)
            && $nuevoEstado !== $cita['estado']) {
            return ['exito' => false, 'msg' => 'La cita ya está cerrada'];
        }

        $stmt = $this->pdo->prepare("UPDATE cita SET estado = ? WHERE id_cita = ?");
        $stmt->execute([$nuevoEstado, $idCita]);
        return ['exito' => true];
    }

    // ---------------------------------------------------------
    // Reportes
    // ---------------------------------------------------------

    public function ingresosPorBarbero(string $desde, string $hasta): array
    {
        $sql = "SELECT b.id_barbero, u.nombre,
                       COUNT(DISTINCT c.id_cita) AS citas,
                       COALESCE(SUM(cs.precio_aplicado), 0) AS ingresos
                FROM barbero b
                INNER JOIN usuario u ON u.id_usuario = b.id_usuario
                LEFT JOIN cita c ON c.id_barbero = b.id_barbero
                     AND c.estado = 'atendida'
                     AND c.fecha BETWEEN ? AND ?
                LEFT JOIN cita_servicio cs ON cs.id_cita = c.id_cita
                GROUP BY b.id_barbero, u.nombre
                ORDER BY ingresos DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$desde, $hasta]);
        return $stmt->fetchAll();
    }

    public function citasPorDia(string $desde, string $hasta): array
    {
        $sql = "SELECT fecha, COUNT(*) AS total
                FROM cita
                WHERE fecha BETWEEN ? AND ?
                  AND estado IN ('pendiente','confirmada','atendida')
                GROUP BY fecha
                ORDER BY fecha";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$desde, $hasta]);
        return $stmt->fetchAll();
    }
}