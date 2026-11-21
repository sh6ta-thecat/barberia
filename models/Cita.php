<?php
/**
 * models/Cita.php
 * Entidad de cita. Los servicios asociados se exponen como array de arrays.
 */
class Cita
{
    private int $id_cita = 0;
    private int $id_cliente = 0;
    private int $id_barbero = 0;
    private string $fecha = '';
    private string $hora_inicio = '';
    private string $hora_fin = '';
    private string $estado = 'pendiente';
    private ?string $notas = null;
    private ?string $created_at = null;

    // Datos de join (opcionales)
    private ?string $cliente_nombre = null;
    private ?string $barbero_nombre = null;
    private array $servicios = [];      // ['nombre', 'precio_aplicado']
    private float $total = 0.0;

    public function __construct(array $data = [])
    {
        if (!empty($data)) $this->hydrate($data);
    }

    public static function fromArray(array $r): self
    {
        return new self($r);
    }

    private function hydrate(array $r): void
    {
        if (isset($r['id_cita']))       $this->id_cita     = (int)$r['id_cita'];
        if (isset($r['id_cliente']))    $this->id_cliente  = (int)$r['id_cliente'];
        if (isset($r['id_barbero']))    $this->id_barbero  = (int)$r['id_barbero'];
        if (isset($r['fecha']))         $this->fecha       = (string)$r['fecha'];
        if (isset($r['hora_inicio']))   $this->hora_inicio = (string)$r['hora_inicio'];
        if (isset($r['hora_fin']))      $this->hora_fin    = (string)$r['hora_fin'];
        if (isset($r['estado']))        $this->estado      = (string)$r['estado'];
        if (array_key_exists('notas', $r)) $this->notas = $r['notas'];
        if (isset($r['created_at']))    $this->created_at  = (string)$r['created_at'];
        if (isset($r['cliente_nombre'])) $this->cliente_nombre = (string)$r['cliente_nombre'];
        if (isset($r['barbero_nombre'])) $this->barbero_nombre = (string)$r['barbero_nombre'];
        if (isset($r['total']))         $this->total = (float)$r['total'];
    }

    // ----- getters -----
    public function getIdCita(): int { return $this->id_cita; }
    public function getIdCliente(): int { return $this->id_cliente; }
    public function getIdBarbero(): int { return $this->id_barbero; }
    public function getFecha(): string { return $this->fecha; }
    public function getHoraInicio(): string { return $this->hora_inicio; }
    public function getHoraFin(): string { return $this->hora_fin; }
    public function getEstado(): string { return $this->estado; }
    public function getNotas(): ?string { return $this->notas; }
    public function getCreatedAt(): ?string { return $this->created_at; }
    public function getClienteNombre(): ?string { return $this->cliente_nombre; }
    public function getBarberoNombre(): ?string { return $this->barbero_nombre; }
    public function getServicios(): array { return $this->servicios; }
    public function getTotal(): float { return $this->total; }

    // ----- setters -----
    public function setEstado(string $e): void { $this->estado = $e; }
    public function setNotas(?string $n): void { $this->notas = $n; }
    public function setServicios(array $s): void { $this->servicios = $s; }
    public function setTotal(float $t): void { $this->total = $t; }

    // ----- helpers de presentación -----
    public function getFechaHoraInicio(): string
    {
        return date('d/m/Y H:i', strtotime($this->fecha . ' ' . $this->hora_inicio));
    }

    public function getDuracionMin(): int
    {
        if (!$this->hora_inicio || !$this->hora_fin) return 0;
        return (int)round(
            (strtotime($this->hora_fin) - strtotime($this->hora_inicio)) / 60
        );
    }

    public function esActiva(): bool
    {
        return in_array($this->estado, ['pendiente', 'confirmada'], true);
    }

    public function esCancelable(): bool
    {
        if (!$this->esActiva()) return false;
        $inicio = strtotime($this->fecha . ' ' . $this->hora_inicio);
        return ($inicio - time()) >= CANCELACION_MIN_MINUTOS * 60;
    }

    public function toArray(): array
    {
        return [
            'id_cita'        => $this->id_cita,
            'id_cliente'     => $this->id_cliente,
            'id_barbero'     => $this->id_barbero,
            'fecha'          => $this->fecha,
            'hora_inicio'    => $this->hora_inicio,
            'hora_fin'       => $this->hora_fin,
            'estado'         => $this->estado,
            'notas'          => $this->notas,
            'cliente_nombre' => $this->cliente_nombre,
            'barbero_nombre' => $this->barbero_nombre,
            'total'          => $this->total,
        ];
    }
}