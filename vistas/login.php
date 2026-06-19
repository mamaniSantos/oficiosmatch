<?php
/**
 * vistas/login.php
 * Pantalla de inicio de sesión.
 *
 * Variables inyectadas por LoginController::mostrarLogin():
 *   $error  — string|null   Mensaje de error (credenciales incorrectas, etc.)
 */

$tituloPagina = 'Ingresá';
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

    <!-- ── Alertas de sesión ─────────────────────────────── -->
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

    <?php if (!empty($_SESSION['exito_login'])): ?>
      <div class="alerta-global exito visible" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
          <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        <?= htmlspecialchars($_SESSION['exito_login']) ?>
      </div>
      <?php unset($_SESSION['exito_login']); ?>
    <?php endif; ?>

    <!-- ── Formulario de login ───────────────────────────── -->
    <section>
      <h2 class="form-titulo">Ingresá a tu cuenta</h2>

      <!--
        action → POST /ingresar
        El Router mapea POST /ingresar → LoginController::procesarLogin
      -->
      <form id="formLogin" action="<?= APP_URL ?>/ingresar" method="POST" novalidate autocomplete="on">

        <div class="form-grid">

          <!-- Email -->
          <div class="form-grupo" id="grupoEmail">
            <label class="form-label" for="email">EMAIL</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                  <polyline points="22,6 12,13 2,6"/>
                </svg>
              </span>
              <input class="form-input" type="email" id="email" name="email"
                     placeholder="tu@email.com" autocomplete="username"
                     aria-describedby="errorEmail" aria-required="true" maxlength="150">
            </div>
            <div class="msg-error" id="errorEmail" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
              <span>Ingresá un email válido.</span>
            </div>
          </div>

          <!-- Contraseña -->
          <div class="form-grupo" id="grupoContrasena">
            <label class="form-label" for="contrasena">CONTRASEÑA</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
              </span>
              <input class="form-input" type="password" id="contrasena" name="contrasena"
                     placeholder="Mínimo 6 caracteres" autocomplete="current-password"
                     aria-describedby="errorContrasena" aria-required="true" maxlength="128">
              <button type="button" class="btn-ver-pass" id="btnVerPass" aria-label="Mostrar contraseña">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
            <div class="msg-error" id="errorContrasena" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
              <span>Ingresá tu contraseña.</span>
            </div>
          </div>

        </div><!-- /.form-grid -->

        <!-- ¿Olvidaste tu contraseña? → GET /recuperar -->
        <div style="text-align:right; margin-top:6px;">
          <a href="<?= APP_URL ?>/recuperar"
             style="font-size:.78rem; color:var(--gris-medio); text-decoration:none; transition:color .2s;"
             onmouseover="this.style.color='var(--naranja)'"
             onmouseout="this.style.color='var(--gris-medio)'">
            ¿Olvidaste tu contraseña?
          </a>
        </div>

        <button type="submit" class="btn-ingresar" id="btnIngresar" style="margin-top:16px;" aria-label="Ingresar al sistema">
          <span class="spinner" aria-hidden="true"></span>
          <span class="btn-texto">Ingresar</span>
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <line x1="5" y1="12" x2="19" y2="12"/>
            <polyline points="12 5 19 12 12 19"/>
          </svg>
        </button>

      </form>
    </section>

    <div class="divider">o</div>

    <!-- Link a registro → GET /registro -->
    <p class="link-accion">
      ¿No tenés cuenta?&nbsp;<a href="<?= APP_URL ?>/registro">Registrate gratis</a>
    </p>

    <?php require_once RAIZ . 'vistas/layouts/footer.php'; ?>

  </article>
</main>
