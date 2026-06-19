/**
 * public/app.js
 * Scripts globales de OfficiosMatch
 *
 * Módulos:
 *   1. Carrusel de fondo — rota las .bg-slide y sincroniza los dots
 *   2. Toggle mostrar/ocultar contraseña
 *   3. Toggle tipo de cuenta en registro (Cliente / Trabajador)
 *   4. Validación del formulario de login en el cliente
 *   5. Validación del formulario de registro en el cliente
 */

document.addEventListener('DOMContentLoaded', () => {

  iniciarCarrusel();
  iniciarToggleContrasena();
  iniciarToggleTipoCuenta();
  iniciarValidacionLogin();
  iniciarValidacionRegistro();

});

// ══════════════════════════════════════════════════════════
//  1. CARRUSEL DE FONDO
// ══════════════════════════════════════════════════════════

function iniciarCarrusel() {
  const slides           = document.querySelectorAll('.bg-slide');
  const contenedorDots   = document.getElementById('dotsCarrusel');

  if (!slides.length || !contenedorDots) return;

  let indiceActual = 0;

  // Marcar el primer slide como activo (ya viene del PHP, pero lo garantizamos)
  slides[0].classList.add('activo');

  // Crear un dot por cada slide
  slides.forEach((_, i) => {
    const dot = document.createElement('button');
    dot.className    = 'carousel-dot' + (i === 0 ? ' activo' : '');
    dot.setAttribute('role', 'tab');
    dot.setAttribute('aria-label', `Fondo ${i + 1}`);
    dot.addEventListener('click', () => irASlide(i));
    contenedorDots.appendChild(dot);
  });

  // Ir a un slide específico
  function irASlide(nuevoIndice) {
    const dots = contenedorDots.querySelectorAll('.carousel-dot');

    slides[indiceActual].classList.remove('activo');
    dots[indiceActual].classList.remove('activo');

    indiceActual = nuevoIndice;

    slides[indiceActual].classList.add('activo');
    dots[indiceActual].classList.add('activo');
  }

  // Avanzar automáticamente cada 5 segundos
  setInterval(() => {
    irASlide((indiceActual + 1) % slides.length);
  }, 5000);
}

// ══════════════════════════════════════════════════════════
//  2. TOGGLE MOSTRAR / OCULTAR CONTRASEÑA
// ══════════════════════════════════════════════════════════

function iniciarToggleContrasena() {
  // Login: botón con id fijo
  const btnVerPass = document.getElementById('btnVerPass');
  const inputPass  = document.getElementById('contrasena');

  if (btnVerPass && inputPass) {
    btnVerPass.addEventListener('click', () => {
      const oculta = inputPass.type === 'password';
      inputPass.type = oculta ? 'text' : 'password';
      btnVerPass.setAttribute('aria-label', oculta ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
  }

  // Registro: botones con data-objetivo apuntando al id del input
  document.querySelectorAll('.btn-ver-pass[data-objetivo]').forEach(btn => {
    btn.addEventListener('click', () => {
      const objetivo = document.getElementById(btn.dataset.objetivo);
      if (!objetivo) return;
      objetivo.type = objetivo.type === 'password' ? 'text' : 'password';
    });
  });
}

// ══════════════════════════════════════════════════════════
//  3. TOGGLE TIPO DE CUENTA (registro)
// ══════════════════════════════════════════════════════════

function iniciarToggleTipoCuenta() {
  const botonesToggle   = document.querySelectorAll('.tipo-btn');
  const campoTipoOculto = document.getElementById('campoTipo');
  const camposTrabajador = document.getElementById('camposTrabajador');

  if (!botonesToggle.length) return;

  botonesToggle.forEach(boton => {
    boton.addEventListener('click', () => {
      botonesToggle.forEach(b => b.classList.remove('activo'));
      boton.classList.add('activo');

      const tipo = boton.dataset.tipo;
      if (campoTipoOculto)   campoTipoOculto.value = tipo;
      if (camposTrabajador)  camposTrabajador.classList.toggle('visible', tipo === 'trabajador');
    });
  });
}

// ══════════════════════════════════════════════════════════
//  4. VALIDACIÓN DEL FORMULARIO DE LOGIN
// ══════════════════════════════════════════════════════════

function iniciarValidacionLogin() {
  const formulario = document.getElementById('formLogin');
  if (!formulario) return;

  formulario.addEventListener('submit', evento => {
    let hayErrores = false;

    limpiarError('grupoEmail');
    limpiarError('grupoContrasena');

    const email      = document.getElementById('email');
    const contrasena = document.getElementById('contrasena');

    if (!email?.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
      mostrarError('grupoEmail', 'errorEmail');
      hayErrores = true;
    }

    if (!contrasena?.value.trim()) {
      mostrarError('grupoContrasena', 'errorContrasena');
      hayErrores = true;
    }

    if (hayErrores) {
      evento.preventDefault();
      return;
    }

    // Mostrar spinner mientras procesa
    const boton = document.getElementById('btnIngresar');
    if (boton) boton.classList.add('cargando');
  });
}

// ══════════════════════════════════════════════════════════
//  5. VALIDACIÓN DEL FORMULARIO DE REGISTRO
// ══════════════════════════════════════════════════════════

function iniciarValidacionRegistro() {
  const formulario = document.getElementById('formRegistro');
  if (!formulario) return;

  formulario.addEventListener('submit', evento => {
    let hayErrores = false;

    const camposALimpiar = [
      'grupoNombre','grupoApellido','grupoDni','grupoTelefono',
      'grupoEmailReg','grupoPassReg','grupoConfirmar','grupoLocalidad','grupoFechaNac'
    ];
    camposALimpiar.forEach(limpiarError);

    const nombre    = document.getElementById('nombre');
    const apellido  = document.getElementById('apellido');
    const dni       = document.getElementById('dni');
    const telefono  = document.getElementById('telefono');
    const locId     = document.getElementById('loc_id');
    const email     = document.getElementById('emailReg');
    const pass      = document.getElementById('contrasenaReg');
    const confirmar = document.getElementById('confirmar');

    if (!nombre?.value.trim())   { mostrarError('grupoNombre',    'errorNombre');   hayErrores = true; }
    if (!apellido?.value.trim()) { mostrarError('grupoApellido',  'errorApellido'); hayErrores = true; }
    if (!dni?.value.trim())      { mostrarError('grupoDni',       'errorDni');      hayErrores = true; }
    if (!telefono?.value.trim()) { mostrarError('grupoTelefono',  'errorTelefono'); hayErrores = true; }
    if (!locId?.value)           { mostrarError('grupoLocalidad', 'errorLocalidad');hayErrores = true; }

    if (!email?.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
      mostrarError('grupoEmailReg', 'errorEmailReg');
      hayErrores = true;
    }

    if (!pass?.value || pass.value.length < 6) {
      mostrarError('grupoPassReg', 'errorPassReg');
      hayErrores = true;
    } else if (pass.value !== confirmar?.value) {
      mostrarError('grupoConfirmar', 'errorConfirmar');
      hayErrores = true;
    }

    const fechaNac = document.getElementById('fecha_nac');
    if (fechaNac?.value) {
      const fechaIngresada = new Date(fechaNac.value);
      const fechaHoy = new Date();
      fechaHoy.setHours(0, 0, 0, 0);
      if (fechaIngresada > fechaHoy) {
        mostrarError('grupoFechaNac', 'errorFechaNac');
        hayErrores = true;
      }
    }

    if (hayErrores) {
      evento.preventDefault();
      return;
    }

    const boton = document.getElementById('btnRegistrarse');
    if (boton) boton.classList.add('cargando');
  });
}

// ══════════════════════════════════════════════════════════
//  FUNCIONES DE APOYO PARA VALIDACIÓN
// ══════════════════════════════════════════════════════════

/**
 * Marca el grupo de campo como inválido y muestra su mensaje de error.
 * @param {string} idGrupo   — id del div.form-grupo
 * @param {string} idMensaje — id del div.msg-error
 */
function mostrarError(idGrupo, idMensaje) {
  const grupo   = document.getElementById(idGrupo);
  const mensaje = document.getElementById(idMensaje);
  if (grupo)   grupo.classList.add('error');
  if (mensaje) mensaje.classList.add('visible');
}

/**
 * Elimina el estado de error de un grupo de campo.
 * @param {string} idGrupo — id del div.form-grupo
 */
function limpiarError(idGrupo) {
  const grupo = document.getElementById(idGrupo);
  if (!grupo) return;
  grupo.classList.remove('error');
  grupo.querySelectorAll('.msg-error').forEach(m => m.classList.remove('visible'));
}
