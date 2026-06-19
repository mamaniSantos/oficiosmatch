<?php
/**
 * controladores/RegistroController.php
 * Gestiona el registro de nuevos usuarios (clientes) y trabajadores.
 */

require_once RAIZ . 'modelos/UsuarioModel.php';

class RegistroController
{
    private UsuarioModel $modeloUsuario;

    public function __construct()
    {
        $this->modeloUsuario = new UsuarioModel();
    }

    // ──────────────────────────────────────────────────────
    //  GET /registro → Mostrar formulario
    // ──────────────────────────────────────────────────────

    /**
     * Carga la vista de registro con todos los datos necesarios
     * para los selects (localidades, nacionalidades, oficios, formas de pago).
     */
    public function mostrarRegistro(): void
    {
        if (!empty($_SESSION['usuario']['id'])) {
            $this->redirigir('/dashboard');
        }

        $localidades    = $this->modeloUsuario->obtenerLocalidades();
        $nacionalidades = $this->modeloUsuario->obtenerNacionalidades();
        $oficios        = $this->modeloUsuario->obtenerOficios();
        $formasDePago   = $this->modeloUsuario->obtenerFormasDePago();

        $error = $_SESSION['error_registro'] ?? null;
        unset($_SESSION['error_registro']);

        require_once RAIZ . 'vistas/registro.php';
    }

    // ──────────────────────────────────────────────────────
    //  POST /registrarse → Persistir nuevo usuario
    // ──────────────────────────────────────────────────────

    /**
     * Valida todos los campos, verifica unicidad de email y DNI,
     * y persiste el registro en la tabla correspondiente.
     * En caso de éxito redirige al login con mensaje.
     * En caso de error vuelve al formulario con los mensajes.
     */
    public function procesarRegistro(): void
    {
        $tipo   = $_POST['tipo'] ?? 'usuario';
        $datos  = $this->recogerDatosComunes();
        $errores = $this->validarDatosComunes($datos);

        // Campos adicionales del trabajador
        if ($tipo === 'trabajador') {
            $datos['ofi_id'] = (int)($_POST['ofi_id'] ?? 0);
            $datos['fdp_id'] = (int)($_POST['fdp_id'] ?? 0);
            if (empty($datos['ofi_id'])) $errores[] = 'Seleccioná un oficio.';
            if (empty($datos['fdp_id'])) $errores[] = 'Seleccioná una forma de cobro.';
        }

        if (!empty($errores)) {
            $_SESSION['error_registro'] = implode('<br>', array_map('htmlspecialchars', $errores));
            $this->redirigir('/registro');
            return;
        }

        if ($this->modeloUsuario->emailYaExiste($datos['email'])) {
            $_SESSION['error_registro'] = htmlspecialchars('El email ya está registrado.');
            $this->redirigir('/registro');
            return;
        }

        if ($this->modeloUsuario->dniYaExiste($datos['dni'])) {
            $_SESSION['error_registro'] = htmlspecialchars('El DNI ya está registrado.');
            $this->redirigir('/registro');
            return;
        }

        $idInsertado = $tipo === 'trabajador'
            ? $this->modeloUsuario->registrarTrabajador($datos)
            : $this->modeloUsuario->registrarUsuario($datos);

        if (!$idInsertado) {
            $_SESSION['error_registro'] = htmlspecialchars('Ocurrió un error al guardar tu cuenta. Intentá de nuevo.');
            $this->redirigir('/registro');
            return;
        }

        $_SESSION['exito_login'] = '¡Cuenta creada! Ya podés ingresar.';
        $this->redirigir('/');
    }

    // ──────────────────────────────────────────────────────
    //  MÉTODOS PRIVADOS DE APOYO
    // ──────────────────────────────────────────────────────

    /**
     * Recoge y sanea los campos compartidos por usuarios y trabajadores.
     */
    private function recogerDatosComunes(): array
    {
        return [
            'nombre'     => trim($_POST['nombre']    ?? ''),
            'apellido'   => trim($_POST['apellido']  ?? ''),
            'dni'        => trim($_POST['dni']       ?? ''),
            'direccion'  => trim($_POST['direccion'] ?? ''),
            'telefono'   => trim($_POST['telefono']  ?? ''),
            'email'      => strtolower(trim($_POST['email'] ?? '')),
            'contrasena' => $_POST['contrasena'] ?? '',
            'confirmar'  => $_POST['confirmar']  ?? '',
            'fecha_nac'  => $_POST['fecha_nac']  ?? '',
            'sexo'       => $_POST['sexo']       ?? '',
            'nac_id'     => (int)($_POST['nac_id'] ?? 0),
            'loc_id'     => (int)($_POST['loc_id'] ?? 0),
        ];
    }

    /**
     * Valida campos comunes y devuelve un array de mensajes de error.
     * Array vacío = todo válido.
     */
    private function validarDatosComunes(array $datos): array
    {
        $errores = [];

        if (empty($datos['nombre']))   $errores[] = 'El nombre es obligatorio.';
        if (empty($datos['apellido'])) $errores[] = 'El apellido es obligatorio.';
        if (empty($datos['dni']))      $errores[] = 'El DNI es obligatorio.';
        if (empty($datos['telefono'])) $errores[] = 'El teléfono es obligatorio.';
        if (empty($datos['loc_id']))   $errores[] = 'Seleccioná una localidad.';
        if (empty($datos['nac_id']))   $errores[] = 'Seleccioná una nacionalidad.';

        if (!empty($datos['fecha_nac'])) {
            $fechaIngresada = DateTime::createFromFormat('Y-m-d', $datos['fecha_nac']);
            if ($fechaIngresada) {
                $hoy = new DateTime();
                $hoy->setTime(0, 0, 0);
                $fechaIngresada->setTime(0, 0, 0);
                if ($fechaIngresada > $hoy) {
                    $errores[] = 'La fecha de nacimiento no puede ser posterior a hoy.';
                }
            }
        }

        if (empty($datos['email']) || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El formato del email no es válido.';
        }

        if (strlen($datos['contrasena']) < 6) {
            $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
        } elseif ($datos['contrasena'] !== $datos['confirmar']) {
            $errores[] = 'Las contraseñas no coinciden.';
        }

        return $errores;
    }

    /**
     * Redirige a una ruta interna de la aplicación.
     */
    private function redirigir(string $ruta): void
    {
        header('Location: ' . APP_URL . $ruta);
        exit;
    }
}
