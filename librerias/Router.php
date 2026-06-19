<?php
/**
 * librerias/Router.php
 * Enrutador simple: mapea método HTTP + ruta → controlador + acción.
 */

class Router
{
    /** @var array<int, array{metodo:string, ruta:string, controlador:string, accion:string}> */
    private array $rutas = [];

    /**
     * Registra una ruta en el enrutador.
     *
     * @param string $metodoHttp  'GET' o 'POST'
     * @param string $ruta        Ruta sin prefijo de subdirectorio  Ej: '/', '/registro'
     * @param string $controlador Nombre exacto de la clase controladora
     * @param string $accion      Método público a invocar
     */
    public function agregarRuta(string $metodoHttp, string $ruta, string $controlador, string $accion): void
    {
        $this->rutas[] = [
            'metodo'      => strtoupper($metodoHttp),
            'ruta'        => $ruta,
            'controlador' => $controlador,
            'accion'      => $accion,
        ];
    }

    /**
     * Resuelve la petición actual contra las rutas registradas
     * y ejecuta el controlador correspondiente.
     */
    public function despachar(): void
    {
        $metodo = $_SERVER['REQUEST_METHOD'];
        $ruta   = $this->obtenerRutaLimpia();

        foreach ($this->rutas as $entrada) {
            if ($entrada['metodo'] === $metodo && $entrada['ruta'] === $ruta) {
                $this->ejecutarControlador($entrada['controlador'], $entrada['accion']);
                return;
            }
        }

        $this->responder404();
    }

    // ──────────────────────────────────────────────────────
    //  MÉTODOS PRIVADOS
    // ──────────────────────────────────────────────────────

    /**
     * Extrae la ruta limpia de la URI actual quitando:
     *   - La query string
     *   - El subdirectorio base del proyecto (ej: /Oficiosmatch)
     *
     * Funciona tanto si la app está en la raíz del servidor
     * como dentro de un subdirectorio (XAMPP, WAMP, etc.).
     */
    private function obtenerRutaLimpia(): string
    {
        // URI sin query string
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rawurldecode($uri);

        // Subdirectorio donde vive index.php  → ej: /Oficiosmatch
        // SCRIPT_NAME es /Oficiosmatch/index.php  → dirname = /Oficiosmatch
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        // Eliminar el prefijo base de la URI
        if ($base !== '' && strncasecmp($uri, $base, strlen($base)) === 0) {
            $uri = substr($uri, strlen($base));
        }

        // Normalizar: siempre empieza con / y sin barra final
        $uri = '/' . ltrim($uri, '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        return $uri;
    }

    /**
     * Instancia el controlador y llama al método indicado.
     * El archivo ya fue incluido en index.php; esta función
     * sólo hace la comprobación defensiva.
     */
    private function ejecutarControlador(string $nombreControlador, string $nombreAccion): void
    {
        if (!class_exists($nombreControlador)) {
            // Intento de carga tardía (por si alguien llama al router sin cargar todo)
            $archivo = RAIZ . 'controladores/' . $nombreControlador . '.php';
            if (!file_exists($archivo)) {
                http_response_code(500);
                die("Error interno: controlador no encontrado → {$nombreControlador}");
            }
            require_once $archivo;
        }

        if (!method_exists($nombreControlador, $nombreAccion)) {
            http_response_code(500);
            die("Error interno: acción no encontrada → {$nombreControlador}::{$nombreAccion}");
        }

        $instancia = new $nombreControlador();
        $instancia->{$nombreAccion}();
    }

    /**
     * Responde con HTTP 404 y una página mínima.
     */
    private function responder404(): void
    {
        http_response_code(404);
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
              <title>404 — Página no encontrada</title></head>
              <body style="font-family:sans-serif;text-align:center;padding:60px">
              <h1>404</h1><p>Página no encontrada.</p>
              <a href="' . APP_URL . '/">Volver al inicio</a></body></html>';
        exit;
    }
}
