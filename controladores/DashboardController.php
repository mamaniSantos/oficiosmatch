<?php
/**
 * controladores/DashboardController.php
 * Controla el panel principal del usuario autenticado.
 */

class DashboardController
{
    // ──────────────────────────────────────────────────────
    //  GET /dashboard → Panel principal
    // ──────────────────────────────────────────────────────

    /**
     * Muestra el dashboard.
     * Si no hay sesión activa redirige al login.
     */
    public function mostrarDashboard(): void
    {
        $this->requerirSesionActiva();

        $usuario = $_SESSION['usuario'];

        require_once RAIZ . 'vistas/dashboard.php';
    }

    // ──────────────────────────────────────────────────────
    //  MÉTODOS PRIVADOS DE APOYO
    // ──────────────────────────────────────────────────────

    /**
     * Verifica que exista una sesión válida.
     * Si no la hay, redirige al login sin exponer la ruta solicitada.
     */
    private function requerirSesionActiva(): void
    {
        if (empty($_SESSION['usuario']['id'])) {
            header('Location: ' . APP_URL . '/');
            exit;
        }
    }
}
