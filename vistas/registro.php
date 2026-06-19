<?php
/**
 * vistas/registro.php
 * Formulario de creación de cuenta (cliente o prestador de servicio).
 *
 * Variables inyectadas por RegistroController::mostrarRegistro():
 *   $localidades    — array  [{loc_id, loc_desc}, ...]
 *   $nacionalidades — array  [{nac_id, nac_desc}, ...]
 *   $oficios        — array  [{ofi_id, ofi_nombre}, ...]
 *   $formasDePago   — array  [{fdp_id, fdp_nombre}, ...]
 *   $error          — string|null
 */

$tituloPagina = 'Crear cuenta';
require_once RAIZ . 'vistas/layouts/header.php';
?>

<main class="pagina">
  <article class="panel panel--wide">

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

    <h2 class="form-titulo">Crear cuenta</h2>

    <!-- ── Alerta de error ───────────────────────────────── -->
    <?php if (!empty($error)): ?>
      <div class="alerta-global error visible" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8"  x2="12"    y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <?= $error /* ya viene saneado con htmlspecialchars desde el controlador */ ?>
      </div>
    <?php endif; ?>

    <!-- ── Selector de tipo de cuenta ───────────────────── -->
    <div class="tipo-toggle" id="tipoToggle" role="group" aria-label="Tipo de cuenta">
      <button type="button" class="tipo-btn activo" data-tipo="usuario" id="btnCliente">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
        Soy Cliente
      </button>
      <button type="button" class="tipo-btn" data-tipo="trabajador" id="btnTrabajador">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
        </svg>
        Soy Prestador de Servicio
      </button>
    </div>

    <!-- ── Formulario ────────────────────────────────────── -->
    <!--
      action → POST /registrarse
      El Router mapea POST /registrarse → RegistroController::procesarRegistro
    -->
    <form id="formRegistro" action="<?= APP_URL ?>/registrarse" method="POST" novalidate autocomplete="on">

      <!-- Tipo de cuenta (oculto, lo escribe el JS al hacer toggle) -->
      <input type="hidden" name="tipo" id="campoTipo" value="usuario">

      <div class="form-grid">

        <!-- Nombre / Apellido -->
        <div class="form-grid form-grid--2">

          <div class="form-grupo" id="grupoNombre">
            <label class="form-label" for="nombre">NOMBRE *</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
              </span>
              <input class="form-input" type="text" id="nombre" name="nombre"
                     placeholder="Juan" autocomplete="given-name" required maxlength="80">
            </div>
            <div class="msg-error" id="errorNombre" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>El nombre es obligatorio.</span>
            </div>
          </div>

          <div class="form-grupo" id="grupoApellido">
            <label class="form-label" for="apellido">APELLIDO *</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
              </span>
              <input class="form-input" type="text" id="apellido" name="apellido"
                     placeholder="García" autocomplete="family-name" required maxlength="80">
            </div>
            <div class="msg-error" id="errorApellido" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>El apellido es obligatorio.</span>
            </div>
          </div>

        </div><!-- /.form-grid--2 -->

        <!-- DNI / Teléfono -->
        <div class="form-grid form-grid--2">

          <div class="form-grupo" id="grupoDni">
            <label class="form-label" for="dni">DNI *</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="2" y="5" width="20" height="14" rx="2"/>
                  <line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
              </span>
              <input class="form-input" type="text" id="dni" name="dni"
                     placeholder="30111222" inputmode="numeric" required maxlength="12">
            </div>
            <div class="msg-error" id="errorDni" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>El DNI es obligatorio.</span>
            </div>
          </div>

          <div class="form-grupo" id="grupoTelefono">
            <label class="form-label" for="telefono">TELÉFONO *</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.61 4.4 2 2 0 0 1 3.6 2.21h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6 6l1.06-.95a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21.73 17z"/>
                </svg>
              </span>
              <input class="form-input" type="tel" id="telefono" name="telefono"
                     placeholder="1134001100" autocomplete="tel" required maxlength="20">
            </div>
            <div class="msg-error" id="errorTelefono" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>El teléfono es obligatorio.</span>
            </div>
          </div>

        </div><!-- /.form-grid--2 -->

        <!-- Dirección -->
        <div class="form-grupo">
          <label class="form-label" for="direccion">DIRECCIÓN *</label>
          <div class="campo-wrap">
            <span class="campo-icono" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
              </svg>
            </span>
            <input class="form-input" type="text" id="direccion" name="direccion"
                   placeholder="Calle 13 Nº 45" autocomplete="street-address" maxlength="120">
          </div>
        </div>

        <!-- Fecha nacimiento / Sexo -->
        <div class="form-grid form-grid--2">

          <div class="form-grupo" id="grupoFechaNac">
            <label class="form-label" for="fecha_nac">FECHA DE NACIMIENTO</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                  <line x1="16" y1="2" x2="16" y2="6"/>
                  <line x1="8"  y1="2" x2="8"  y2="6"/>
                  <line x1="3"  y1="10" x2="21" y2="10"/>
                </svg>
              </span>
              <input class="form-input" type="date" id="fecha_nac" name="fecha_nac" autocomplete="bday" max="<?= date('Y-m-d') ?>">
            </div>
            <div class="msg-error" id="errorFechaNac" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>La fecha no puede ser posterior a hoy.</span>
            </div>
          </div>

          <div class="form-grupo">
            <label class="form-label" for="sexo">SEXO</label>
            <div class="campo-wrap">
              <select class="form-select sin-icono" id="sexo" name="sexo">
                <option value="">Seleccioná...</option>
                <option value="M">Masculino</option>
                <option value="F">Femenino</option>
                <option value="X">No binario</option>
              </select>
            </div>
          </div>

        </div><!-- /.form-grid--2 -->

        <!-- Localidad / Nacionalidad -->
        <div class="form-grid form-grid--2">

          <div class="form-grupo" id="grupoLocalidad">
            <label class="form-label" for="loc_id">LOCALIDAD *</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"/>
                  <line x1="2" y1="12" x2="22" y2="12"/>
                  <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                </svg>
              </span>
              <select class="form-select" id="loc_id" name="loc_id" required>
                <option value="">Seleccioná...</option>
                <?php foreach ($localidades as $loc): ?>
                  <option value="<?= (int)$loc['loc_id'] ?>"><?= htmlspecialchars($loc['loc_desc']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="msg-error" id="errorLocalidad" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>Seleccioná una localidad.</span>
            </div>
          </div>

          <div class="form-grupo">
            <label class="form-label" for="nac_id">NACIONALIDAD *</label>
            <div class="campo-wrap">
              <select class="form-select sin-icono" id="nac_id" name="nac_id" required>
                <option value="">Seleccioná...</option>
                <?php foreach ($nacionalidades as $nac): ?>
                  <option value="<?= (int)$nac['nac_id'] ?>"><?= htmlspecialchars($nac['nac_desc']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

        </div><!-- /.form-grid--2 -->

        <!-- ── Campos exclusivos del TRABAJADOR (ocultos por JS) ── -->
        <div class="campos-trabajador" id="camposTrabajador">
          <div class="form-grid form-grid--2">

            <div class="form-grupo">
              <label class="form-label" for="ofi_id">OFICIO *</label>
              <div class="campo-wrap">
                <span class="campo-icono" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                  </svg>
                </span>
                <select class="form-select" id="ofi_id" name="ofi_id">
                  <option value="">Seleccioná...</option>
                  <?php foreach ($oficios as $of): ?>
                    <option value="<?= (int)$of['ofi_id'] ?>"><?= htmlspecialchars($of['ofi_nombre']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="form-grupo">
              <label class="form-label" for="fdp_id">FORMA DE COBRO *</label>
              <div class="campo-wrap">
                <span class="campo-icono" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                  </svg>
                </span>
                <select class="form-select" id="fdp_id" name="fdp_id">
                  <option value="">Seleccioná...</option>
                  <?php foreach ($formasDePago as $fdp): ?>
                    <option value="<?= (int)$fdp['fdp_id'] ?>"><?= htmlspecialchars($fdp['fdp_nombre']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

          </div>
        </div><!-- /.campos-trabajador -->

        <!-- Email -->
        <div class="form-grupo" id="grupoEmailReg">
          <label class="form-label" for="emailReg">EMAIL *</label>
          <div class="campo-wrap">
            <span class="campo-icono" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
            </span>
            <input class="form-input" type="email" id="emailReg" name="email"
                   placeholder="tu@email.com" autocomplete="email" required maxlength="150">
          </div>
          <div class="msg-error" id="errorEmailReg" role="alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span>Ingresá un email válido.</span>
          </div>
        </div>

        <!-- Contraseña / Confirmar -->
        <div class="form-grid form-grid--2">

          <div class="form-grupo" id="grupoPassReg">
            <label class="form-label" for="contrasenaReg">CONTRASEÑA *</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
              </span>
              <input class="form-input" type="password" id="contrasenaReg" name="contrasena"
                     placeholder="Mínimo 6 caracteres" autocomplete="new-password" required maxlength="128">
              <button type="button" class="btn-ver-pass" data-objetivo="contrasenaReg" aria-label="Mostrar contraseña">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
            <div class="msg-error" id="errorPassReg" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>Mínimo 6 caracteres.</span>
            </div>
          </div>

          <div class="form-grupo" id="grupoConfirmar">
            <label class="form-label" for="confirmar">CONFIRMAR CONTRASEÑA *</label>
            <div class="campo-wrap">
              <span class="campo-icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
              </span>
              <input class="form-input" type="password" id="confirmar" name="confirmar"
                     placeholder="Repetí la contraseña" autocomplete="new-password" required maxlength="128">
            </div>
            <div class="msg-error" id="errorConfirmar" role="alert">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>Las contraseñas no coinciden.</span>
            </div>
          </div>

        </div><!-- /.form-grid--2 contraseñas -->

      </div><!-- /.form-grid principal -->

      <button type="submit" class="btn-ingresar" id="btnRegistrarse" style="margin-top:8px;" aria-label="Crear cuenta">
        <span class="spinner" aria-hidden="true"></span>
        <span class="btn-texto">Crear cuenta</span>
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
          <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <line x1="19" y1="8" x2="19" y2="14"/>
          <line x1="22" y1="11" x2="16" y2="11"/>
        </svg>
      </button>

    </form>

    <div class="divider">o</div>

    <!-- Link a login → GET / -->
    <p class="link-accion">
      ¿Ya tenés cuenta?&nbsp;<a href="<?= APP_URL ?>/">Ingresá acá</a>
    </p>

    <?php require_once RAIZ . 'vistas/layouts/footer.php'; ?>

  </article>
</main>
