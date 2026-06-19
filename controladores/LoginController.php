<?php
/**
 * controladores/LoginController.php
 * Gestiona el ingreso, cierre de sesión y recuperación de contraseña.
 */

require_once RAIZ . 'modelos/UsuarioModel.php';

class LoginController
{
    private UsuarioModel $modeloUsuario;

    public function __construct()
    {
        $this->modeloUsuario = new UsuarioModel();
    }

    // ──────────────────────────────────────────────────────
    //  GET /  → Mostrar pantalla de login
    // ──────────────────────────────────────────────────────

    /**
     * Muestra la vista de inicio de sesión.
     * Si ya hay sesión activa redirige al dashboard.
     */
    public function mostrarLogin(): void
    {
        if ($this->haySesionActiva()) {
            $this->redirigir('/dashboard');
        }

        // Recuperar y limpiar mensaje de error previo
        $error = $_SESSION['error_login'] ?? null;
        unset($_SESSION['error_login']);

        require_once RAIZ . 'vistas/login.php';
    }

    // ──────────────────────────────────────────────────────
    //  POST /ingresar → Procesar credenciales
    // ──────────────────────────────────────────────────────

    /**
     * Valida las credenciales.
     * Busca primero en `usuarios` (clientes) y luego en `trabajadores`.
     * Si son correctas inicia sesión y redirige al dashboard.
     */
    public function procesarLogin(): void
    {
        $email      = trim($_POST['email']      ?? '');
        $contrasena = trim($_POST['contrasena'] ?? '');

        if (empty($email) || empty($contrasena)) {
            $_SESSION['error_login'] = 'Completá todos los campos.';
            $this->redirigir('/');
            return;
        }

        // Buscar primero como cliente
        $cuenta = $this->modeloUsuario->buscarUsuarioPorEmail($email);
        $tipo   = 'usuario';

        // Si no existe como cliente, buscar como trabajador
        if (!$cuenta) {
            $cuenta = $this->modeloUsuario->buscarTrabajadorPorEmail($email);
            $tipo   = 'trabajador';
        }

        // Clave del campo contraseña según tipo de tabla
        $campoContrasena = $tipo === 'usuario' ? 'usu_contrasena' : 'tb_contrasena';

        if (!$cuenta || !$this->modeloUsuario->verificarContrasena($contrasena, $cuenta[$campoContrasena])) {
            $_SESSION['error_login'] = 'Email o contraseña incorrectos.';
            $this->redirigir('/');
            return;
        }

        // Verificar estado de la cuenta
        $campoEstado = $tipo === 'usuario' ? 'usu_estado' : 'tb_estado';
        if (($cuenta[$campoEstado] ?? '') !== 'activo') {
            $_SESSION['error_login'] = 'Tu cuenta está deshabilitada. Contactá a soporte.';
            $this->redirigir('/');
            return;
        }

        $this->iniciarSesionUsuario($cuenta, $tipo);
        $this->redirigir('/dashboard');
    }

    // ──────────────────────────────────────────────────────
    //  GET /recuperar → Mostrar formulario de recuperación
    // ──────────────────────────────────────────────────────

    /**
     * Muestra la vista de recuperación de contraseña.
     * Maneja tanto GET (mostrar formulario) como el resultado
     * del POST (mensaje de éxito en sesión).
     */
    public function mostrarRecuperar(): void
    {
        $error = $_SESSION['error_recuperar'] ?? null;
        $exito = $_SESSION['exito_recuperar'] ?? null;
        unset($_SESSION['error_recuperar'], $_SESSION['exito_recuperar']);

        require_once RAIZ . 'vistas/recuperar.php';
    }

    // ──────────────────────────────────────────────────────
    //  GET /salir → Cerrar sesión
    // ──────────────────────────────────────────────────────

    /**
     * Destruye la sesión activa y redirige al login
     * con un mensaje de confirmación.
     */
    public function cerrarSesion(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '',
                time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }

        session_destroy();

        // Iniciar nueva sesión sólo para guardar el mensaje
        session_start();
        $_SESSION['exito_login'] = 'Sesión cerrada correctamente.';

        $this->redirigir('/');
    }

    // ──────────────────────────────────────────────────────
    //  MÉTODOS PRIVADOS DE APOYO
    // ──────────────────────────────────────────────────────

    /**
     * Persiste en sesión los datos del usuario autenticado.
     */
    private function iniciarSesionUsuario(array $cuenta, string $tipo): void
    {
        session_regenerate_id(true); // Prevenir session fixation

        if ($tipo === 'usuario') {
            $_SESSION['usuario'] = [
                'id'     => $cuenta['usu_id'],
                'nombre' => $cuenta['usu_nom'],
                'email'  => $cuenta['usu_email'],
                'rol'    => $cuenta['rol_id'],
                'tipo'   => 'usuario',
            ];
        } else {
            $_SESSION['usuario'] = [
                'id'     => $cuenta['tb_id'],
                'nombre' => $cuenta['tb_nom'],
                'email'  => $cuenta['tb_email'],
                'rol'    => $cuenta['rol_id'],
                'tipo'   => 'trabajador',
            ];
        }
    }

    /**
     * Comprueba si hay una sesión activa válida.
     */
    private function haySesionActiva(): bool
    {
        return !empty($_SESSION['usuario']['id']);
    }

    /**
     * Redirige a una ruta interna de la aplicación.
     * Usa APP_URL para construir la URL absoluta correcta
     * independientemente del subdirectorio donde esté instalada la app.
     */
    private function redirigir(string $ruta): void
    {
        header('Location: ' . APP_URL . $ruta);
        exit;
    }
}
