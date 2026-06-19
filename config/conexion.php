<?php
/**
 * config/conexion.php
 * Clase Conexion — singleton PDO para toda la aplicación.
 */

class Conexion
{
    private static ?PDO $instancia = null;

    /**
     * Evita que se instancie directamente desde afuera.
     */
    private function __construct() {}

    /**
     * Devuelve la única instancia de PDO.
     * Si aún no existe, la crea y configura.
     */
    public static function obtenerInstancia(): PDO
    {
        if (self::$instancia === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NOMBRE,
                DB_CHARSET
            );

            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instancia = new PDO($dsn, DB_USUARIO, DB_CONTRASENA, $opciones);
            } catch (PDOException $e) {
                // En producción loguear el error, no mostrarlo
                if (APP_ENTORNO === 'desarrollo') {
                    die('Error de conexión: ' . $e->getMessage());
                } else {
                    die('Error al conectar con la base de datos.');
                }
            }
        }

        return self::$instancia;
    }
}
