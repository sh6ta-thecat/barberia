<?php
// ------------------------------------------------------------
// Zona horaria
// ------------------------------------------------------------
date_default_timezone_set('America/Lima');

// ------------------------------------------------------------
// Definir Base de datos
// ------------------------------------------------------------
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'barberia');
define('DB_USER',    'root');
define('DB_PASS',    '');          // En XAMPP por defecto va vacío
define('DB_CHARSET', 'utf8mb4');

// ------------------------------------------------------------
// Rutas base (ajusta si cambias la carpeta del proyecto)
// ------------------------------------------------------------
define('BASE_URL', '/barberia/public');          // URL pública
define('BASE_PATH', dirname(__DIR__));            // Ruta física raíz del proyecto

// ------------------------------------------------------------
// Reglas de negocio
// ------------------------------------------------------------
define('LIMITE_CITAS_ACTIVAS',      3);    // máx. citas activas por cliente
define('ANTICIPACION_MIN_MINUTOS',  60);   // mínimo 1h para reservar
define('CANCELACION_MIN_MINUTOS',   120);  // mínimo 2h para cancelar
define('DURACION_DEFAULT_MIN',      30);   // fallback si un servicio no tiene duración

// Estados válidos de una cita
define('ESTADOS_CITA', [
    'pendiente',
    'confirmada',
    'atendida',
    'cancelada',
    'no_asistio',
]);

// Estados que cuentan como "activos" (bloquean agenda y cuentan para el límite)
define('ESTADOS_ACTIVOS', ['pendiente', 'confirmada']);

// Descanso diario (no se ofrecen horarios en este rango)
define('DESCANSO_INICIO', '13:00:00');
define('DESCANSO_FIN',    '14:00:00');

// Granularidad de los slots de reserva (minutos)
define('SLOT_MINUTOS', 15);

// ------------------------------------------------------------
// Seguridad / sesión
// ------------------------------------------------------------
define('SESSION_NAME', 'BARBERIA_SESS');
define('SESSION_LIFETIME', 60 * 60 * 4); // 4 horas

// ------------------------------------------------------------
// Mensajes genéricos (para no repetirlos en cada archivo)
// ------------------------------------------------------------
define('MSG_ERROR_GENERICO', 'Ocurrió un error, intenta nuevamente.');
define('MSG_NO_AUTORIZADO',  'No tienes permiso para realizar esta acción.');