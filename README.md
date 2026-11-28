# Sistema Web de Gestión de Citas y Servicios - Barbería

Sistema completo para la gestión de citas, servicios y agenda de barberos, desarrollado en PHP puro (sin frameworks) bajo el patrón de diseño **DAO (Data Access Object)** para la separación de la lógica de negocio y el acceso a datos.

## Características principales

- **Roles definidos:** Administrador, Barbero y Cliente.
- **Anti-spam:** Límite de citas activas por cliente, email y teléfono únicos.
- **Reserva inteligente:** Cálculo automático de disponibilidad basado en duración de servicios, descansos y bloqueos de agenda.
- **Vista semanal (Kanban):** Los barberos visualizan su semana completa con tarjetas de citas y acciones rápidas.
- **Reportes:** Ingresos por barbero y citas por día (para el administrador).
- **Diseño UX/UI:** Interfaz pública editorial (estilo barbería clásica), paneles internos modernos y totalmente responsive.

## Requisitos previos

- PHP 7.4 o superior (recomendado PHP 8.x)
- MySQL 5.7 o superior / MariaDB 10.4+
- Servidor web Apache (XAMPP, Laragon, WAMP, etc.)

## Instalación (Local)

1. **Clonar o copiar el proyecto:**
   Coloca la carpeta del proyecto dentro de tu servidor local (ej. `C:\xampp\htdocs\barberia`).

2. **Base de Datos:**
   - Abre phpMyAdmin o tu gestor de MySQL.
   - Crea una base de datos llamada `barberia` con cotejamiento `utf8mb4_unicode_ci`.
   - Importa el archivo `sql/schema.sql` (crea las tablas).
   - Importa el archivo `sql/seed.sql` (inserta datos de prueba: 1 admin, 3 barberos, 6 servicios).

3. **Configuración:**
   Abre el archivo `config/constantes.php` y verifica las credenciales de la base de datos:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', ''); // En XAMPP usualmente está vacío
   define('DB_NAME', 'barberia');
   define('BASE_URL', '/barberia/public'); // Ajusta según tu carpeta en htdocs
