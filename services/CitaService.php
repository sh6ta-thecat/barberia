<?php
/**
 * services/CitaService.php
 * Orquesta DAOs para el flujo de reserva.
 * Reglas de aplicación (anticipación mínima, validación de servicios)
 * viven aquí; las de persistencia/solapamiento viven en CitaDAO.
 */
require_once __DIR__ . '/../dao/CitaDAO.php';
require_once __DIR__ . '/../dao/ServicioDAO.php';
require_once __DIR__ . '/../dao/BarberoDAO.php';
require_once __DIR__ . '/../config/constantes.php';

class CitaService
{
    private CitaDAO $citaDAO;
    private ServicioDAO $servicioDAO;
    private BarberoDAO $barberoDAO;

    public function __construct()
    {
        $this->citaDAO     = new CitaDAO();
        $this->servicioDAO = new ServicioDAO();
        $this->barberoDAO  = new BarberoDAO();
    }

    /**
     * Reserva una cita.
     * Validaciones de aplicación:
     *  - Barbero activo.
     *  - Al menos un servicio válido y activo.
     *  - Anticipación mínima.
     *  - Fecha no anterior a hoy.
     * Luego delega a CitaDAO::crear() que aplica solapamiento/límite/bloqueo.
     */
    public function reservar(
        int $idCliente,
        int $idBarbero,
        array $idsServicios,
        string $fecha,
        string $horaInicio
    ): array {
        // 1. Barbero
        $barbero = $this->barberoDAO->buscarPorId($idBarbero);
        if (!$barbero || (int)$barbero['activo'] !== 1) {
            return ['exito' => false, 'msg' => 'Barbero no disponible'];
        }

        // 2. Servicios
        $idsServicios = array_values(array_unique(array_map('intval', $idsServicios)));
        $servicios = $this->servicioDAO->buscarPorIds($idsServicios);
        if (count($servicios) !== count($idsServicios)) {
            return ['exito' => false, 'msg' => 'Uno o más servicios no son válidos'];
        }

        // 3. Fecha/hora válidas
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return ['exito' => false, 'msg' => 'Fecha inválida'];
        }
        if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $horaInicio)) {
            return ['exito' => false, 'msg' => 'Hora inválida'];
        }
        $horaInicio = strlen($horaInicio) === 5 ? $horaInicio . ':00' : $horaInicio;

        $inicio = new DateTime("$fecha $horaInicio");
        $ahora  = new DateTime();
        if ($inicio < $ahora) {
            return ['exito' => false, 'msg' => 'No puedes reservar en el pasado'];
        }
        $diffMin = ($inicio->getTimestamp() - $ahora->getTimestamp()) / 60;
        if ($diffMin < ANTICIPACION_MIN_MINUTOS) {
            return ['exito' => false, 'msg' => 'Debes reservar con al menos 1 hora de anticipación'];
        }

        // 4. Duración total
        $duracionTotal = 0;
        foreach ($servicios as $s) {
            $duracionTotal += (int)$s['duracion_min'];
        }
        if ($duracionTotal <= 0) {
            $duracionTotal = DURACION_DEFAULT_MIN;
        }

        // 5. Delegar al DAO (aplica reglas de persistencia)
        return $this->citaDAO->crear(
            $idCliente,
            $idBarbero,
            $idsServicios,
            $fecha,
            $horaInicio,
            $duracionTotal
        );
    }

    /**
     * Cancela una cita aplicando las reglas de CitaDAO::cambiarEstado.
     */
    public function cancelar(int $idCita, int $idCliente): array
    {
        return $this->citaDAO->cambiarEstado($idCita, 'cancelada', 'cliente', $idCliente);
    }

    /**
     * Cambio de estado desde admin/barbero.
     */
    public function cambiarEstado(int $idCita, string $nuevoEstado, string $rol, ?int $idActor = null): array
    {
        return $this->citaDAO->cambiarEstado($idCita, $nuevoEstado, $rol, $idActor);
    }

    /**
     * Listado para el cliente.
     */
    public function citasDeCliente(int $idCliente): array
    {
        return $this->citaDAO->citasDeCliente($idCliente);
    }

    /**
     * Agenda diaria del barbero.
     */
    public function agendaBarbero(int $idBarbero, string $fecha): array
    {
        return $this->citaDAO->agendaBarbero($idBarbero, $fecha);
    }
}