<?php
/**
 * models/Barbero.php
 */
class Barbero
{
    private int $id_barbero = 0;
    private int $id_usuario = 0;
    private ?string $especialidad = null;
    private ?string $foto = null;
    private ?string $bio = null;

    // Datos de usuario (join) opcionales
    private ?string $nombre = null;
    private ?string $email = null;
    private ?string $telefono = null;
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
        if (isset($r['id_barbero']))      $this->id_barbero   = (int)$r['id_barbero'];
        if (isset($r['id_usuario']))      $this->id_usuario   = (int)$r['id_usuario'];
        if (array_key_exists('especialidad', $r)) $this->especialidad = $r['especialidad'];
        if (array_key_exists('foto', $r))         $this->foto         = $r['foto'];
        if (array_key_exists('bio', $r))          $this->bio          = $r['bio'];
        if (isset($r['nombre']))    $this->nombre   = (string)$r['nombre'];
        if (isset($r['email']))     $this->email    = (string)$r['email'];
        if (isset($r['telefono']))  $this->telefono = $r['telefono'] !== null ? (string)$r['telefono'] : null;
        if (isset($r['activo']))    $this->activo   = (bool)$r['activo'];
    }

    // ----- getters -----
    public function getIdBarbero(): int { return $this->id_barbero; }
    public function getIdUsuario(): int { return $this->id_usuario; }
    public function getEspecialidad(): ?string { return $this->especialidad; }
    public function getFoto(): ?string { return $this->foto; }
    public function getBio(): ?string { return $this->bio; }
    public function getNombre(): ?string { return $this->nombre; }
    public function getEmail(): ?string { return $this->email; }
    public function getTelefono(): ?string { return $this->telefono; }
    public function isActivo(): bool { return $this->activo; }

    // ----- setters -----
    public function setIdBarbero(int $id): void { $this->id_barbero = $id; }
    public function setIdUsuario(int $id): void { $this->id_usuario = $id; }
    public function setEspecialidad(?string $e): void { $this->especialidad = $e; }
    public function setFoto(?string $f): void { $this->foto = $f; }
    public function setBio(?string $b): void { $this->bio = $b; }

    public function getNombreMostrar(): string
    {
        return $this->nombre ?? 'Barbero #' . $this->id_barbero;
    }

    public function toArray(): array
    {
        return [
            'id_barbero'   => $this->id_barbero,
            'id_usuario'   => $this->id_usuario,
            'especialidad' => $this->especialidad,
            'foto'         => $this->foto,
            'bio'          => $this->bio,
            'nombre'       => $this->nombre,
            'email'        => $this->email,
            'telefono'     => $this->telefono,
            'activo'       => $this->activo,
        ];
    }
}