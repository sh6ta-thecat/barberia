<?php
/**
 * config/conexion.php
 * Singleton de conexión PDO.
 * Uso: $pdo = Conexion::get();
 */

require_once __DIR__ . '/constantes.php';

class Conexion
{
    /** @var PDO|null */
    private static ?PDO $pdo = null;

    /**
     * Devuelve la instancia única de PDO.
     * Lanza PDOException si la conexión falla (no la silencia).
     */
    public static function get(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // prepares reales
            PDO::ATTR_PERSISTENT         => false, // evita conexiones persistentes en XAMPP
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET,
        ];

        try {
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);

            // Forzar zona horaria de la sesión MySQL igual que PHP
            self::$pdo->exec("SET time_zone = '-05:00'");
        } catch (PDOException $e) {
            // En producción: loguear y mostrar mensaje genérico.
            // En desarrollo: mostrar detalle.
            if (self::esEntornoDev()) {
                throw new PDOException(
                    'Error de conexión a la BD: ' . $e->getMessage(),
                    (int)$e->getCode()
                );
            }
            error_log('[DB] ' . $e->getMessage());
            http_response_code(500);
            die(MSG_ERROR_GENERICO);
        }

        return self::$pdo;
    }

    /**
     * Cierra la conexión (útil en scripts CLI o tests).
     */
    public static function cerrar(): void
    {
        self::$pdo = null;
    }

    /**
     * Detecta si estamos en entorno de desarrollo.
     * Ajusta según tu setup (XAMPP local => true).
     */
    private static function esEntornoDev(): bool
    {
        $host = $_SERVER['SERVER_NAME'] ?? 'localhost';
        return in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    }

    // Evitar clonación e instanciación directa
    private function __construct() {}
    private function __clone() {}
}