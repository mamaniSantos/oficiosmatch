<?php
/**
 * index.php — Front Controller de OfficiosMatch
 * Todas las peticiones pasan por aquí gracias al .htaccess
 *
 * RUTAS REGISTRADAS:
 *   GET  /             → LoginController::mostrarLogin
 *   GET  /registro     → RegistroController::mostrarRegistro
 *   GET  /recuperar    → LoginController::mostrarRecuperar
 *   GET  /dashboard    → DashboardController::mostrarDashboard
 *   GET  /salir        → LoginController::cerrarSesion
 *   POST /ingresar     → LoginController::procesarLogin
 *   POST /registrarse  → RegistroController::procesarRegistro
 */

// ── 1. Constantes de rutas del sistema ────────────────────
define('RAIZ', __DIR__ . DIRECTORY_SEPARATOR);

// ── 2. Configuración (define APP_URL, DB_*, etc.) ─────────
require_once RAIZ . 'config/config.php';

// ── 3. Sesión (antes de cualquier output ni redirección) ───
session_start();

// ── 4. Autoload de clases del proyecto ────────────────────
require_once RAIZ . 'librerias/Router.php';
require_once RAIZ . 'modelos/UsuarioModel.php';
require_once RAIZ . 'controladores/LoginController.php';
require_once RAIZ . 'controladores/RegistroController.php';
require_once RAIZ . 'controladores/DashboardController.php';

// ── 5. Enrutador ──────────────────────────────────────────
$enrutador = new Router();

// Rutas GET
$enrutador->agregarRuta('GET', '/',           'LoginController',     'mostrarLogin');
$enrutador->agregarRuta('GET', '/registro',   'RegistroController',  'mostrarRegistro');
$enrutador->agregarRuta('GET', '/recuperar',  'LoginController',     'mostrarRecuperar');
$enrutador->agregarRuta('GET', '/dashboard',  'DashboardController', 'mostrarDashboard');
$enrutador->agregarRuta('GET', '/salir',      'LoginController',     'cerrarSesion');

// Rutas POST
$enrutador->agregarRuta('POST', '/ingresar',    'LoginController',    'procesarLogin');
$enrutador->agregarRuta('POST', '/registrarse', 'RegistroController', 'procesarRegistro');

// ── 6. Despachar ──────────────────────────────────────────
$enrutador->despachar();
