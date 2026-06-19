<?php
/**
 * vistas/recuperar.php
 * Pantalla de recuperación de contraseña.
 *
 * Variables inyectadas por LoginController::mostrarRecuperar():
 *   $error   — string|null
 *   $exito   — string|null
 */

$tituloPagina = 'Recuperar contraseña';
require_once RAIZ . 'vistas/layouts/header.php';
?>

<main class="pagina">
  <article class="panel">

    <!-- ── Logo ─────────────────────────────────────────── -->
    <header class="logo-wrap">
      <div class="logo-svg-wrap" aria-label="Logo Oficios Match">
        <?php require RAIZ . 'vistas/partials/logo-svg.php'; ?>
      </div>
      <div>
        <h1 class="logo-titulo">Oficios<span>Match!</span></h1>
        <p class="logo-subtitulo">Tu oficio, tu trabajo</p>
      </div>
    </header>

    <h2 class="form-titulo">Recuperar contraseña</h2>
    <p style="color:var(--gris-medio); font-size:.88rem; margin-bottom:20px; text-align:center;">
      Ingresá tu email y te enviaremos las instrucciones para restablecer tu contraseña.
    </p>

    <!-- ── Alertas ───────────────────────────────────────── -->
    <?php if (!empty($error)): ?>
      <div class="alerta-global error visible" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8"  x2="12"    y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($exito)): ?>
      <div class="alerta-global exito visible" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
          <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        <?= htmlspecialchars($exito) ?>
      </div>
    <?php endif; ?>

    <!-- ── Formulario ────────────────────────────────────── -->
    <section>
      <form id="formRecuperar" action="<?= APP_URL ?>/recuperar" method="POST" novalidate autocomplete="on">

        <div class="form-grid">
          <div class="form-grupo" id="grupoEmailRec">
            <label class="form-label" for="emailRec">EMAIL</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                  <polyline points="22,6 12,13 2,6"/>
                </svg>
              </span>
              <input class="form-input" type="email" id="emailRec" name="email"
                     placeholder="tu@email.com" autocomplete="email" required maxlength="150">
            </div>
            <div class="msg-error" id="errorEmailRec" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>Ingresá un email válido.</span>
            </div>
          </div>
        </div>

        <button type="submit" class="btn-ingresar" id="btnRecuperar" style="margin-top:16px;">
          <span class="spinner" aria-hidden="true"></span>
          <span class="btn-texto">Enviar instrucciones</span>
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <line x1="22" y1="2" x2="11" y2="13"/>
            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
          </svg>
        </button>

      </form>
    </section>

    <div class="divider">o</div>

    <!-- Volver al login → GET / -->
    <p class="link-accion">
      <a href="<?= APP_URL ?>/">← Volver al inicio de sesión</a>
    </p>

    <?php require_once RAIZ . 'vistas/layouts/footer.php'; ?>

  </article>
</main>
