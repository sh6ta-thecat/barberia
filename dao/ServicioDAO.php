<?php
/**
 * dao/ServicioDAO.php
 * CRUD de servicios y cálculo de duración total.
 */
require_once __DIR__ . '/../config/conexion.php';

class ServicioDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::get();
    }

    public function listarActivos(): array
    {
        return $this->pdo->query(
            "SELECT * FROM servicio WHERE activo = 1 ORDER BY categoria, nombre"
        )->fetchAll();
    }

    public function listarTodos(): array
    {
        return $this->pdo->query("SELECT * FROM servicio ORDER BY categoria, nombre")->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM servicio WHERE id_servicio = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Devuelve los servicios solicitados (solo los válidos y activos).
     * Si el número devuelto != al solicitado, el llamador debe rechazar.
     */
    public function buscarPorIds(array $ids): array
    {
        if (empty($ids)) return [];

        $ids = array_values(array_unique(array_map('intval', $ids)));
        $ph  = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $this->pdo->prepare(
            "SELECT * FROM servicio WHERE activo = 1 AND id_servicio IN ($ph)"
        );
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }

    /** Suma la duración (minutos) de una lista de servicios. */
    public function duracionTotal(array $idsServicios): int
    {
        $servicios = $this->buscarPorIds($idsServicios);
        $total = 0;
        foreach ($servicios as $s) {
            $total += (int)$s['duracion_min'];
        }
        return $total > 0 ? $total : DURACION_DEFAULT_MIN;
    }

        public function crear(
        string $nombre,
        ?string $descripcion,
        float $precio,
        int $duracionMin,
        string $categoria = 'general',
        ?string $imagen = null
    ): int {
        $stmt = $this->pdo->prepare(
            "INSERT INTO servicio (nombre, descripcion, precio, duracion_min, categoria, imagen)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$nombre, $descripcion, $precio, $duracionMin, $categoria, $imagen]);
        return (int)$this->pdo->lastInsertId();
    }

    public function actualizar(
        int $id,
        string $nombre,
        ?string $descripcion,
        float $precio,
        int $duracionMin,
        string $categoria,
        bool $activo,
        ?string $imagen = null
    ): bool {
        // Si se sube una nueva imagen, actualizamos la columna
        if ($imagen !== null) {
            $stmt = $this->pdo->prepare(
                "UPDATE servicio
                 SET nombre = ?, descripcion = ?, precio = ?, duracion_min = ?, categoria = ?, activo = ?, imagen = ?
                 WHERE id_servicio = ?"
            );
            return $stmt->execute([
                $nombre, $descripcion, $precio, $duracionMin, $categoria, (int)$activo, $imagen, $id
            ]);
        } else {
            // Si no se sube imagen, mantenemos la que ya tenía
            $stmt = $this->pdo->prepare(
                "UPDATE servicio
                 SET nombre = ?, descripcion = ?, precio = ?, duracion_min = ?, categoria = ?, activo = ?
                 WHERE id_servicio = ?"
            );
            return $stmt->execute([
                $nombre, $descripcion, $precio, $duracionMin, $categoria, (int)$activo, $id
            ]);
        }
    }

    /** Baja lógica: no rompe citas históricas. */
    public function desactivar(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE servicio SET activo = 0 WHERE id_servicio = ?");
        return $stmt->execute([$id]);
    }
}