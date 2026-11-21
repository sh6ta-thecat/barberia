<?php
/**
 * models/Servicio.php
 */
class Servicio
{
    private int $id_servicio = 0;
    private string $nombre = '';
    private ?string $descripcion = null;
    private float $precio = 0.0;
    private int $duracion_min = 0;
    private string $categoria = 'general';
    private bool $activo = true;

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
        if (isset($r['id_servicio']))     $this->id_servicio = (int)$r['id_servicio'];
        if (isset($r['nombre']))          $this->nombre      = (string)$r['nombre'];
        if (array_key_exists('descripcion', $r)) $this->descripcion = $r['descripcion'];
        if (isset($r['precio']))          $this->precio      = (float)$r['precio'];
        if (isset($r['duracion_min']))    $this->duracion_min = (int)$r['duracion_min'];
        if (isset($r['categoria']))       $this->categoria   = (string)$r['categoria'];
        if (isset($r['activo']))          $this->activo      = (bool)$r['activo'];
    }

    // ----- getters -----
    public function getIdServicio(): int { return $this->id_servicio; }
    public function getNombre(): string { return $this->nombre; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getPrecio(): float { return $this->precio; }
    public function getDuracionMin(): int { return $this->duracion_min; }
    public function getCategoria(): string { return $this->categoria; }
    public function isActivo(): bool { return $this->activo; }

    // ----- setters -----
    public function setNombre(string $n): void { $this->nombre = $n; }
    public function setDescripcion(?string $d): void { $this->descripcion = $d; }
    public function setPrecio(float $p): void { $this->precio = $p; }
    public function setDuracionMin(int $d): void { $this->duracion_min = $d; }
    public function setCategoria(string $c): void { $this->categoria = $c; }
    public function setActivo(bool $a): void { $this->activo = $a; }

    public function getPrecioFormateado(): string
    {
        return 'S/ ' . number_format($this->precio, 2);
    }

    public function getDuracionTexto(): string
    {
        $m = $this->duracion_min;
        if ($m < 60) return "{$m} min";
        $h = intdiv($m, 60);
        $r = $m % 60;
        return $r === 0 ? "{$h} h" : "{$h} h {$r} min";
    }

    public function toArray(): array
    {
        return [
            'id_servicio'  => $this->id_servicio,
            'nombre'       => $this->nombre,
            'descripcion'  => $this->descripcion,
            'precio'       => $this->precio,
            'duracion_min' => $this->duracion_min,
            'categoria'    => $this->categoria,
            'activo'       => $this->activo,
        ];
    }
}