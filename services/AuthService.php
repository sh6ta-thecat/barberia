<?php
/**
 * services/AuthService.php
 * Orquesta el registro y el login.
 * Reglas:
 *  - Email y teléfono únicos.
 *  - Contraseña hasheada en el DAO.
 *  - Sesión iniciada tras login correcto.
 */
require_once __DIR__ . '/../dao/UsuarioDAO.php';
require_once __DIR__ . '/../config/constantes.php';

class AuthService
{
    private UsuarioDAO $usuarioDAO;

    public function __construct()
    {
        $this->usuarioDAO = new UsuarioDAO();
    }

    /**
     * Registro de cliente.
     * Devuelve ['exito'=>bool, 'id_usuario'=>int, 'msg'=>string].
     */
    public function registrarCliente(
        string $nombre,
        string $email,
        string $telefono,
        string $password
    ): array {
        $nombre   = trim($nombre);
        $email    = trim(strtolower($email));
        $telefono = trim($telefono);

        if ($nombre === '' || $email === '' || $telefono === '' || $password === '') {
            return ['exito' => false, 'msg' => 'Todos los campos son obligatorios'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['exito' => false, 'msg' => 'Email inválido'];
        }
        if (!preg_match('/^\d{6,15}$/', $telefono)) {
            return ['exito' => false, 'msg' => 'Teléfono inválido (solo dígitos, 6–15)'];
        }
        if (strlen($password) < 6) {
            return ['exito' => false, 'msg' => 'La contraseña debe tener al menos 6 caracteres'];
        }
        if ($this->usuarioDAO->existeEmail($email)) {
            return ['exito' => false, 'msg' => 'El email ya está registrado'];
        }
        if ($this->usuarioDAO->existeTelefono($telefono)) {
            return ['exito' => false, 'msg' => 'El teléfono ya está registrado'];
        }

        try {
            $id = $this->usuarioDAO->crear($nombre, $email, $telefono, $password, 'cliente');
            return ['exito' => true, 'id_usuario' => $id];
        } catch (Throwable $e) {
            return ['exito' => false, 'msg' => MSG_ERROR_GENERICO];
        }
    }

    /**
     * Login genérico (cliente / barbero / admin).
     * Devuelve ['exito'=>bool, 'rol'=>string, 'msg'=>string].
     */
    public function login(string $email, string $password): array
    {
        $email = trim(strtolower($email));
        $u = $this->usuarioDAO->buscarPorEmail($email);

        if (!$u || !password_verify($password, $u['password_hash'])) {
            return ['exito' => false, 'msg' => 'Credenciales inválidas'];
        }

        $this->iniciarSesion([
            'id_usuario' => (int)$u['id_usuario'],
            'rol'        => $u['rol'],
            'nombre'     => $u['nombre'],
        ]);

        return ['exito' => true, 'rol' => $u['rol']];
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    private function iniciarSesion(array $datos): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $datos['id_usuario'];
        $_SESSION['rol']        = $datos['rol'];
        $_SESSION['nombre']     = $datos['nombre'];
    }
}