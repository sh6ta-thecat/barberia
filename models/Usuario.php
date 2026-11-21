<?php
/**
 * models/Usuario.php
 * Entidad de usuario.
 */
class Usuario
{
    private int $id_usuario = 0;
    private string $nombre = '';
    private string $email = '';
    private ?string $telefono = null;
    private string $rol = 'cliente';
    private bool $activo = true;
    private ?string $fecha_registro = null;

    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            $this->hydrate($data);
        }
    }

    public static function fromArray(array $r): self
    {
        return new self($r);
    }

    private function hydrate(array $r): void
    {
        if (isset($r['id_usuario']))     $this->id_usuario     = (int)$r['id_usuario'];
        if (isset($r['nombre']))         $this->nombre         = (string)$r['nombre'];
        if (isset($r['email']))          $this->email          = (string)$r['email'];
        if (array_key_exists('telefono', $r)) $this->telefono  = $r['telefono'] !== null ? (string)$r['telefono'] : null;
        if (isset($r['rol']))            $this->rol            = (string)$r['rol'];
        if (isset($r['activo']))         $this->activo         = (bool)$r['activo'];
        if (isset($r['fecha_registro'])) $this->fecha_registro = (string)$r['fecha_registro'];
    }

    // ----- getters -----
    public function getIdUsuario(): int { return $this->id_usuario; }
    public function getNombre(): string { return $this->nombre; }
    public function getEmail(): string { return $this->email; }
    public function getTelefono(): ?string { return $this->telefono; }
    public function getRol(): string { return $this->rol; }
    public function isActivo(): bool { return $this->activo; }
    public function getFechaRegistro(): ?string { return $this->fecha_registro; }

    // ----- setters -----
    public function setIdUsuario(int $id): void { $this->id_usuario = $id; }
    public function setNombre(string $n): void { $this->nombre = $n; }
    public function setEmail(string $e): void { $this->email = $e; }
    public function setTelefono(?string $t): void { $this->telefono = $t; }
    public function setRol(string $r): void { $this->rol = $r; }
    public function setActivo(bool $a): void { $this->activo = $a; }

    // ----- helpers -----
    public function esAdmin(): bool    { return $this->rol === 'admin'; }
    public function esBarbero(): bool  { return $this->rol === 'barbero'; }
    public function esCliente(): bool  { return $this->rol === 'cliente'; }

    public function toArray(): array
    {
        return [
            'id_usuario'     => $this->id_usuario,
            'nombre'         => $this->nombre,
            'email'          => $this->email,
            'telefono'       => $this->telefono,
            'rol'            => $this->rol,
            'activo'         => $this->activo,
            'fecha_registro' => $this->fecha_registro,
        ];
    }
}