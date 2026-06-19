<?php
/**
 * modelos/UsuarioModel.php
 * Modelo que gestiona las tablas `usuarios` y `trabajadores`.
 *
 * Estructura de tablas esperada (ver dump_oficiosmatchV2_3.sql):
 *
 *  localidades  → loc_id, loc_desc, prov_id
 *  nacionalidades → nac_id, nac_desc
 *  oficios      → ofi_id, ofi_nombre
 *  formasDePago → fdp_id, fdp_nombre, fdp_desc
 *  usuarios     → usu_id, usu_nom, usu_ape, usu_dni, usu_dire, usu_tel_m,
 *                 usu_email, usu_contrasena, usu_fech_nac, usu_sexo,
 *                 usu_estado, nac_id, loc_id, rol_id
 *  trabajadores → tb_id, tb_nom, tb_ape, tb_dni, tb_dire, tb_tel_m,
 *                 tb_email, tb_contrasena, tb_fech_nac, tb_sexo,
 *                 tb_estado, nac_id, loc_id, rol_id, ofi_id, fdp_id
 */

require_once RAIZ . 'config/conexion.php';

class UsuarioModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Conexion::obtenerInstancia();
    }

    // ══════════════════════════════════════════════════════
    //  AUTENTICACIÓN
    // ══════════════════════════════════════════════════════

    /**
     * Busca un usuario (cliente) por email.
     * Retorna el array del registro o null si no existe.
     */
    public function buscarUsuarioPorEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT usu_id,
                    usu_nom,
                    usu_ape,
                    usu_email,
                    usu_contrasena,
                    usu_estado,
                    rol_id
               FROM usuarios
              WHERE usu_email = :email
              LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Busca un trabajador por email.
     * Retorna el array del registro o null si no existe.
     */
    public function buscarTrabajadorPorEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT tb_id,
                    tb_nom,
                    tb_ape,
                    tb_email,
                    tb_contrasena,
                    tb_estado,
                    rol_id,
                    ofi_id
               FROM trabajadores
              WHERE tb_email = :email
              LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Verifica si la contraseña en texto plano coincide con el hash guardado.
     */
    public function verificarContrasena(string $contrasenaPlana, string $hashGuardado): bool
    {
        return password_verify($contrasenaPlana, $hashGuardado);
    }

    // ══════════════════════════════════════════════════════
    //  REGISTRO DE USUARIO (CLIENTE)
    // ══════════════════════════════════════════════════════

    /**
     * Inserta un nuevo cliente en la tabla `usuarios`.
     * Retorna el ID generado o false si falla.
     *
     * Columnas de la tabla: usu_nom, usu_ape, usu_dni, usu_dire, usu_tel_m,
     * usu_email, usu_contrasena, usu_fech_nac, usu_sexo, nac_id, loc_id, rol_id
     */
    public function registrarUsuario(array $datos): int|false
    {
        $stmt = $this->db->prepare(
            'INSERT INTO usuarios
                 (usu_nom, usu_ape, usu_dni,  usu_dire,   usu_tel_m,
                  usu_email, usu_contrasena,   usu_fech_nac, usu_sexo,
                  nac_id,  loc_id, rol_id)
             VALUES
                 (:nom,    :ape,   :dni,    :dire,      :tel,
                  :email,  :pass,           :fech_nac,    :sexo,
                  :nac_id, :loc_id, 2)'
        );

        $ok = $stmt->execute([
            ':nom'      => $datos['nombre'],
            ':ape'      => $datos['apellido'],
            ':dni'      => $datos['dni'],
            ':dire'     => $datos['direccion'],
            ':tel'      => $datos['telefono'],
            ':email'    => $datos['email'],
            ':pass'     => password_hash($datos['contrasena'], PASSWORD_DEFAULT),
            ':fech_nac' => $datos['fecha_nac'] ?: null,
            ':sexo'     => $datos['sexo']       ?: null,
            ':nac_id'   => $datos['nac_id'],
            ':loc_id'   => $datos['loc_id'],
        ]);

        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    // ══════════════════════════════════════════════════════
    //  REGISTRO DE TRABAJADOR
    // ══════════════════════════════════════════════════════

    /**
     * Inserta un nuevo prestador en la tabla `trabajadores`.
     * Retorna el ID generado o false si falla.
     *
     * Columnas de la tabla: tb_nom, tb_ape, tb_dni, tb_dire, tb_tel_m,
     * tb_email, tb_contrasena, tb_fech_nac, tb_sexo, nac_id, loc_id,
     * rol_id, ofi_id, fdp_id
     */
    public function registrarTrabajador(array $datos): int|false
    {
        $stmt = $this->db->prepare(
            'INSERT INTO trabajadores
                 (tb_nom, tb_ape, tb_dni,  tb_dire,  tb_tel_m,
                  tb_email, tb_contrasena, tb_fech_nac, tb_sexo,
                  nac_id,  loc_id, rol_id, ofi_id,  fdp_id)
             VALUES
                 (:nom,   :ape,   :dni,   :dire,    :tel,
                  :email, :pass,          :fech_nac,   :sexo,
                  :nac_id, :loc_id, 3,   :ofi_id, :fdp_id)'
        );

        $ok = $stmt->execute([
            ':nom'      => $datos['nombre'],
            ':ape'      => $datos['apellido'],
            ':dni'      => $datos['dni'],
            ':dire'     => $datos['direccion'],
            ':tel'      => $datos['telefono'],
            ':email'    => $datos['email'],
            ':pass'     => password_hash($datos['contrasena'], PASSWORD_DEFAULT),
            ':fech_nac' => $datos['fecha_nac'] ?: null,
            ':sexo'     => $datos['sexo']       ?: null,
            ':nac_id'   => $datos['nac_id'],
            ':loc_id'   => $datos['loc_id'],
            ':ofi_id'   => $datos['ofi_id'],
            ':fdp_id'   => $datos['fdp_id'],
        ]);

        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    // ══════════════════════════════════════════════════════
    //  UNICIDAD
    // ══════════════════════════════════════════════════════

    /** Comprueba si el email existe en usuarios o trabajadores. */
    public function emailYaExiste(string $email): bool
    {
        $s1 = $this->db->prepare('SELECT 1 FROM usuarios     WHERE usu_email = :e LIMIT 1');
        $s2 = $this->db->prepare('SELECT 1 FROM trabajadores WHERE tb_email  = :e LIMIT 1');
        $s1->execute([':e' => $email]);
        $s2->execute([':e' => $email]);
        return (bool)$s1->fetch() || (bool)$s2->fetch();
    }

    /** Comprueba si el DNI existe en usuarios o trabajadores. */
    public function dniYaExiste(string $dni): bool
    {
        $s1 = $this->db->prepare('SELECT 1 FROM usuarios     WHERE usu_dni = :d LIMIT 1');
        $s2 = $this->db->prepare('SELECT 1 FROM trabajadores WHERE tb_dni  = :d LIMIT 1');
        $s1->execute([':d' => $dni]);
        $s2->execute([':d' => $dni]);
        return (bool)$s1->fetch() || (bool)$s2->fetch();
    }

    // ══════════════════════════════════════════════════════
    //  DATOS AUXILIARES PARA LOS SELECTS DEL FORMULARIO
    // ══════════════════════════════════════════════════════

    /**
     * Devuelve todas las localidades.
     * Tabla: localidades (loc_id PK, loc_desc, prov_id FK)
     */
    public function obtenerLocalidades(): array
    {
        return $this->consultarTodo(
            'SELECT loc_id, loc_desc
               FROM localidades
              ORDER BY loc_desc ASC'
        );
    }

    /**
     * Devuelve todas las nacionalidades.
     * Tabla: nacionalidades (nac_id PK, nac_desc)
     */
    public function obtenerNacionalidades(): array
    {
        return $this->consultarTodo(
            'SELECT nac_id, nac_desc
               FROM nacionalidades
              ORDER BY nac_desc ASC'
        );
    }

    /**
     * Devuelve todos los oficios.
     * Tabla: oficios (ofi_id PK, ofi_nombre)
     */
    public function obtenerOficios(): array
    {
        return $this->consultarTodo(
            'SELECT ofi_id, ofi_nombre
               FROM oficios
              ORDER BY ofi_nombre ASC'
        );
    }

    /**
     * Devuelve todas las formas de pago.
     * Tabla: formasDePago (fdp_id PK, fdp_nombre, fdp_desc)
     */
    public function obtenerFormasDePago(): array
    {
        return $this->consultarTodo(
            'SELECT fdp_id, fdp_nombre
               FROM formasDePago
              ORDER BY fdp_nombre ASC'
        );
    }

    // ══════════════════════════════════════════════════════
    //  MÉTODO PRIVADO DE APOYO
    // ══════════════════════════════════════════════════════

    /**
     * Ejecuta una consulta SELECT sin parámetros y retorna todos los resultados.
     * Centraliza el manejo de errores para las consultas de tablas auxiliares.
     *
     * @throws RuntimeException si la consulta falla (tabla inexistente, etc.)
     */
    private function consultarTodo(string $sql): array
    {
        $resultado = $this->db->query($sql);

        if ($resultado === false) {
            $info = $this->db->errorInfo();
            throw new RuntimeException(
                "Error en consulta SQL: [{$info[0]}] {$info[2]} — Query: {$sql}"
            );
        }

        return $resultado->fetchAll();
    }
}
