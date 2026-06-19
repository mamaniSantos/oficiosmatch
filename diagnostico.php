<?php
/**
 * diagnostico.php — Verificador de base de datos
 *
 * INSTRUCCIONES:
 *   1. Abrí http://localhost/Oficiosmatch/diagnostico.php
 *   2. Revisá los resultados
 *   3. Si hay tablas faltantes o columnas erróneas → reimportá el dump
 *   4. ELIMINÁ este archivo cuando termines (nunca dejarlo en producción)
 */

// Cargar configuración directamente (sin router)
define('RAIZ', __DIR__ . DIRECTORY_SEPARATOR);
require_once RAIZ . 'config/config.php';
require_once RAIZ . 'config/conexion.php';

$db = Conexion::obtenerInstancia();

// Tablas y columnas que el modelo espera encontrar
$tablaEsperada = [
    'localidades'   => ['loc_id', 'loc_desc', 'prov_id'],
    'nacionalidades'=> ['nac_id', 'nac_desc'],
    'oficios'       => ['ofi_id', 'ofi_nombre'],
    'formasDePago'  => ['fdp_id', 'fdp_nombre'],
    'roles'         => ['rol_id', 'rol_nom'],
    'provincias'    => ['prov_id', 'prov_desc'],
    'usuarios'      => ['usu_id','usu_nom','usu_ape','usu_dni','usu_dire','usu_tel_m',
                        'usu_email','usu_contrasena','usu_fech_nac','usu_sexo',
                        'usu_estado','nac_id','loc_id','rol_id'],
    'trabajadores'  => ['tb_id','tb_nom','tb_ape','tb_dni','tb_dire','tb_tel_m',
                        'tb_email','tb_contrasena','tb_fech_nac','tb_sexo',
                        'tb_estado','nac_id','loc_id','rol_id','ofi_id','fdp_id'],
];

$ok  = '✅';
$err = '❌';

?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Diagnóstico BD — OfficiosMatch</title>
  <style>
    body { font-family: monospace; background:#0f172a; color:#e2e8f0; padding:30px; }
    h1   { color:#f97316; }
    h2   { color:#94a3b8; border-bottom:1px solid #334155; padding-bottom:6px; }
    .ok  { color:#4ade80; }
    .err { color:#f87171; font-weight:bold; }
    .tabla { margin-bottom:24px; }
    .col  { display:inline-block; background:#1e293b; border-radius:4px;
            padding:2px 8px; margin:2px; font-size:.85rem; }
    .col.falta { background:#450a0a; color:#fca5a5; }
    pre  { background:#1e293b; padding:16px; border-radius:8px; overflow-x:auto; }
    .aviso { background:#431407; border:1px solid #f97316; border-radius:8px;
             padding:16px; margin-top:24px; color:#fed7aa; }
  </style>
</head>
<body>

<h1>🔧 Diagnóstico de Base de Datos — OfficiosMatch</h1>
<p>Base: <strong><?= DB_NOMBRE ?></strong> | Host: <strong><?= DB_HOST ?></strong></p>

<?php
// Obtener tablas existentes en la BD
$tablasExistentes = [];
foreach ($db->query('SHOW TABLES')->fetchAll(PDO::FETCH_NUM) as $fila) {
    $tablasExistentes[] = $fila[0];
}

$hayErrores = false;

foreach ($tablaEsperada as $tabla => $columnaEsperadas) {
    echo "<div class='tabla'>";
    echo "<h2>Tabla: <code>{$tabla}</code></h2>";

    if (!in_array($tabla, $tablasExistentes)) {
        $hayErrores = true;
        echo "<p class='err'>{$err} TABLA NO EXISTE — reimportá el dump SQL</p>";
        echo "</div>";
        continue;
    }

    // Obtener columnas reales de la tabla
    $columnasReales = [];
    foreach ($db->query("SHOW COLUMNS FROM `{$tabla}`")->fetchAll() as $col) {
        $columnasReales[] = $col['Field'];
    }

    $faltantes = array_diff($columnaEsperadas, $columnasReales);

    if (empty($faltantes)) {
        echo "<p class='ok'>{$ok} Todas las columnas presentes</p>";
    } else {
        $hayErrores = true;
        echo "<p class='err'>{$err} Faltan columnas:</p>";
        foreach ($faltantes as $col) {
            echo "<span class='col falta'>{$col}</span>";
        }
        echo "<br><br>";
    }

    // Mostrar todas las columnas reales
    echo "<div>";
    foreach ($columnasReales as $col) {
        $clase = in_array($col, $faltantes) ? 'col falta' : 'col';
        echo "<span class='{$clase}'>{$col}</span>";
    }
    echo "</div>";

    // Contar filas
    $count = $db->query("SELECT COUNT(*) FROM `{$tabla}`")->fetchColumn();
    echo "<p style='color:#64748b; font-size:.85rem;'>Registros: {$count}</p>";

    echo "</div>";
}

if (!$hayErrores) {
    echo "<div style='background:#052e16;border:1px solid #4ade80;border-radius:8px;padding:16px;color:#86efac;'>
          <strong>{$ok} Todo correcto.</strong> La base de datos coincide con lo esperado por el modelo.
          </div>";
}
?>

<div class="aviso">
  <strong>⚠️ Importante:</strong> Eliminá este archivo (<code>diagnostico.php</code>)
  una vez resuelto el problema. Nunca dejarlo accesible en producción.
</div>

</body>
</html>
