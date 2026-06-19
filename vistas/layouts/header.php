<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($tituloPagina ?? APP_NOMBRE) ?> — <?= APP_NOMBRE ?></title>

  <!--
    CSS: ruta absoluta desde la raíz del servidor web.
    APP_URL se define en config/config.php (ej: http://localhost/Oficiosmatch)
    → el href queda: /Oficiosmatch/public/style.css
  -->
  <link rel="stylesheet" href="<?= APP_URL ?>/public/style.css">
</head>

    <script src="<?= APP_URL ?>/public/app.js" defer></script>
<body>
    
<!-- ── Carrusel de fondo ─────────────────────────────────── -->
<div class="bg-carousel" id="bgCarrusel" role="presentation" aria-hidden="true">
<?php
/*
 * Carga dinámica de imágenes de la carpeta public/imagenes/.
 * Si la carpeta está vacía o no existe, el carrusel queda en negro
 * (el CSS de .bg-slide ya tiene un fallback de color).
 */
$carpetaImagenes = RAIZ . 'public' . DIRECTORY_SEPARATOR . 'imagenes';
$imagenesCarrusel = [];

if (is_dir($carpetaImagenes)) {
    $archivos = scandir($carpetaImagenes) ?: [];
    foreach ($archivos as $archivo) {
        if (preg_match('/\.(jpe?g|png|gif|webp)$/i', $archivo)) {
            $imagenesCarrusel[] = $archivo;
        }
    }
    sort($imagenesCarrusel);
}

// Garantizar al menos un slide vacío para que el CSS no quede roto
if (empty($imagenesCarrusel)) {
    echo '<div class="bg-slide activo"></div>';
} else {
    foreach ($imagenesCarrusel as $i => $img) {
        $clase = $i === 0 ? 'bg-slide activo' : 'bg-slide';
        // URL relativa al servidor: /Oficiosmatch/public/imagenes/fondo-1.jpg
        $urlImagen = APP_URL . '/public/imagenes/' . rawurlencode($img);
        echo '<div class="' . $clase . '" style="background-image:url(\'' . $urlImagen . '\')"></div>' . "\n";
    }
}
?>
</div>

<!-- ── Dots del carrusel ─────────────────────────────────── -->
<div class="carousel-dots" id="dotsCarrusel" role="tablist" aria-label="Fondos del carrusel"></div>
