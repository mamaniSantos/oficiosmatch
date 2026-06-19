<?php
/**
 * config/config.php
 * Lee el archivo .env y define constantes globales de la aplicación.
 */

// Cargar variables del archivo .env
$rutaEnv = RAIZ . '.env';

if (!file_exists($rutaEnv)) {
    die('Error crítico: no se encontró el archivo .env');
}

$lineas = file($rutaEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lineas as $linea) {
    // Ignorar comentarios
    if (str_starts_with(trim($linea), '#')) continue;

    // Separar clave=valor
    [$clave, $valor] = explode('=', $linea, 2);
    $_ENV[trim($clave)] = trim($valor);
}

// ── Constantes de base de datos ────────────────────────────
define('DB_HOST',      $_ENV['DB_HOST']      ?? 'localhost');
define('DB_NOMBRE',    $_ENV['DB_NOMBRE']    ?? 'oficiosmatch');
define('DB_USUARIO',   $_ENV['DB_USUARIO']   ?? 'root');
define('DB_CONTRASENA',$_ENV['DB_CONTRASENA']?? '');
define('DB_CHARSET',   $_ENV['DB_CHARSET']   ?? 'utf8mb4');

// ── Constantes de aplicación ───────────────────────────────
define('APP_NOMBRE',   $_ENV['APP_NOMBRE']   ?? 'OfficiosMatch');
define('APP_URL',      $_ENV['APP_URL']      ?? 'http://localhost/Oficiosmatch');
define('APP_ENTORNO',  $_ENV['APP_ENTORNO']  ?? 'produccion');

// Mostrar errores sólo en desarrollo
if (APP_ENTORNO === 'desarrollo') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
