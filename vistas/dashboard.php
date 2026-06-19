<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel — <?= APP_NOMBRE ?></title>
  <link rel="stylesheet" href="<?= APP_URL ?>/public/style.css">
  <style>
    /* ── Dashboard adicional ── */
    body { overflow-y: auto; }

    .dashboard-layout {
      display: flex;
      min-height: 100vh;
      position: relative;
      z-index: 10;
    }

    /* Sidebar */
    .sidebar {
      width: 240px;
      flex-shrink: 0;
      background: rgba(15, 23, 42, 0.92);
      backdrop-filter: blur(20px);
      border-right: 1px solid rgba(255,255,255,.08);
      display: flex;
      flex-direction: column;
      padding: 28px 0 20px;
    }

    .sidebar-logo {
      padding: 0 24px 28px;
      border-bottom: 1px solid rgba(255,255,255,.06);
    }

    .sidebar-logo .logo-titulo { font-family: var(--fuente-display); font-size: 1.3rem; font-weight: 800; text-transform: uppercase; }
    .sidebar-logo .logo-titulo span { color: var(--naranja); }

    .sidebar-nav { flex: 1; padding: 20px 12px; display: flex; flex-direction: column; gap: 4px; }

    .nav-item {
      display: flex; align-items: center; gap: 12px;
      padding: 10px 14px; border-radius: var(--radio-sm);
      color: var(--gris-medio); text-decoration: none;
      font-size: .88rem; font-weight: 500;
      transition: var(--trans); cursor: pointer; border: none;
      background: none; width: 100%; text-align: left;
    }
    .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
    .nav-item:hover { background: rgba(255,255,255,.06); color: var(--blanco); }
    .nav-item.activo { background: rgba(249,115,22,.15); color: var(--naranja); }
    .nav-item.activo svg { color: var(--naranja); }

    .sidebar-footer { padding: 16px 12px 0; border-top: 1px solid rgba(255,255,255,.06); }

    /* Contenido principal */
    .main-contenido {
      flex: 1;
      padding: 32px 36px;
      overflow-y: auto;
    }

    /* Topbar */
    .topbar {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 32px;
    }
    .topbar-titulo {
      font-family: var(--fuente-display);
      font-size: 1.6rem; font-weight: 700; letter-spacing: .02em;
    }
    .topbar-usuario {
      display: flex; align-items: center; gap: 12px;
    }
    .avatar {
      width: 40px; height: 40px; border-radius: 50%;
      background: linear-gradient(135deg, var(--naranja), #fb923c);
      display: flex; align-items: center; justify-content: center;
      font-family: var(--fuente-display); font-weight: 800;
      font-size: 1rem; color: #fff;
      box-shadow: 0 0 0 3px rgba(249,115,22,.25);
    }
    .topbar-nombre { font-size: .9rem; font-weight: 500; }
    .topbar-rol {
      font-size: .72rem; color: var(--naranja);
      text-transform: uppercase; letter-spacing: .08em;
    }

    /* Tarjetas de estadísticas */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 18px;
      margin-bottom: 32px;
    }
    .stat-card {
      background: rgba(26, 39, 68, 0.8);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,.08);
      border-radius: var(--radio-md);
      padding: 22px 20px;
      transition: var(--trans);
    }
    .stat-card:hover { border-color: rgba(249,115,22,.3); transform: translateY(-2px); }
    .stat-icono {
      width: 44px; height: 44px; border-radius: 10px;
      background: rgba(249,115,22,.12);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 14px;
      color: var(--naranja);
    }
    .stat-icono svg { width: 22px; height: 22px; }
    .stat-valor { font-family: var(--fuente-display); font-size: 2rem; font-weight: 800; line-height: 1; }
    .stat-etiqueta { font-size: .75rem; color: var(--gris-medio); margin-top: 4px; text-transform: uppercase; letter-spacing: .08em; }

    /* Panel de bienvenida */
    .bienvenida-card {
      background: linear-gradient(135deg, rgba(249,115,22,.15) 0%, rgba(26,39,68,.8) 60%);
      border: 1px solid rgba(249,115,22,.2);
      border-radius: var(--radio-lg);
      padding: 28px 32px;
      margin-bottom: 28px;
      display: flex; align-items: center; gap: 24px;
    }
    .bienvenida-texto h2 {
      font-family: var(--fuente-display);
      font-size: 1.5rem; font-weight: 700; margin-bottom: 6px;
    }
    .bienvenida-texto h2 span { color: var(--naranja); }
    .bienvenida-texto p { color: var(--gris-medio); font-size: .9rem; }

    /* Sección de acciones rápidas */
    .seccion-titulo {
      font-family: var(--fuente-display);
      font-size: 1.1rem; font-weight: 700;
      letter-spacing: .04em; margin-bottom: 14px;
      text-transform: uppercase;
    }
    .acciones-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
      gap: 14px;
      margin-bottom: 32px;
    }
    .accion-btn {
      display: flex; flex-direction: column; align-items: center; gap: 10px;
      padding: 22px 16px;
      background: rgba(26, 39, 68, 0.7);
      border: 1.5px solid rgba(255,255,255,.08);
      border-radius: var(--radio-md);
      color: var(--gris-claro); cursor: pointer;
      transition: var(--trans); font-size: .82rem; font-weight: 500;
      text-align: center; text-decoration: none;
    }
    .accion-btn svg { width: 28px; height: 28px; color: var(--naranja); }
    .accion-btn:hover {
      border-color: var(--naranja);
      background: rgba(249,115,22,.1);
      color: var(--blanco);
      transform: translateY(-2px);
    }

    /* Badge tipo de cuenta */
    .badge-tipo {
      display: inline-flex; align-items: center; gap: 5px;
      font-size: .7rem; padding: 3px 10px;
      border-radius: 20px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em;
    }
    .badge-tipo.usuario    { background: rgba(59,130,246,.15); color: #93c5fd; border: 1px solid rgba(59,130,246,.25); }
    .badge-tipo.trabajador { background: rgba(249,115,22,.15);  color: #fdba74; border: 1px solid rgba(249,115,22,.25); }

    @media(max-width: 768px) {
      .sidebar { display: none; }
      .main-contenido { padding: 20px 16px; }
      .stats-grid { grid-template-columns: 1fr 1fr; }
      .bienvenida-card { flex-direction: column; }
    }
  </style>
</head>
<body>

<?php
// Fondo difuso sin carrusel en el dashboard
$usuario = $_SESSION['usuario'];
$inicialNombre = strtoupper(substr($usuario['nombre'], 0, 1));
$esTrabajador  = $usuario['tipo'] === 'trabajador';
?>

<div style="position:fixed;inset:0;z-index:0;background:radial-gradient(ellipse at 20% 50%,rgba(249,115,22,.06) 0%,transparent 60%), linear-gradient(135deg,#0F172A 0%,#1A2744 100%);"></div>

<div class="dashboard-layout">

  <!-- ── Sidebar ───────────────────────────────────────── -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-titulo">OFICIOS<span>MATCH!</span></div>
    </div>

    <nav class="sidebar-nav">
      <a class="nav-item activo" href="#">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
          <polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        Inicio
      </a>

      <?php if ($esTrabajador): ?>
      <a class="nav-item" href="#">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/>
          <line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
        </svg>
        Mis publicaciones
      </a>
      <a class="nav-item" href="#">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        Solicitudes recibidas
      </a>
      <?php else: ?>
      <a class="nav-item" href="#">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        Buscar servicios
      </a>
      <a class="nav-item" href="#">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
        </svg>
        Mis solicitudes
      </a>
      <?php endif; ?>

      <a class="nav-item" href="#">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
        Mi perfil
      </a>
    </nav>

    <div class="sidebar-footer">
      <a class="nav-item" href="<?= APP_URL ?>/salir" style="color:var(--error);">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Cerrar sesión
      </a>
    </div>
  </aside>

  <!-- ── Contenido principal ────────────────────────────── -->
  <main class="main-contenido">

    <!-- Topbar -->
    <div class="topbar">
      <div class="topbar-titulo">Mi Panel</div>
      <div class="topbar-usuario">
        <div>
          <div class="topbar-nombre"><?= htmlspecialchars($usuario['nombre']) ?></div>
          <div class="topbar-rol"><?= $esTrabajador ? 'Prestador de servicios' : 'Cliente' ?></div>
        </div>
        <div class="avatar"><?= $inicialNombre ?></div>
      </div>
    </div>

    <!-- Bienvenida -->
    <div class="bienvenida-card">
      <div style="font-size:3rem;">👋</div>
      <div class="bienvenida-texto">
        <h2>¡Hola, <span><?= htmlspecialchars($usuario['nombre']) ?></span>!</h2>
        <p>
          <?php if ($esTrabajador): ?>
            Desde acá podés gestionar tus publicaciones, ver solicitudes y responder reseñas.
          <?php else: ?>
            Encontrá el profesional que necesitás, seguí tus solicitudes y dejá tus reseñas.
          <?php endif; ?>
        </p>
        <div style="margin-top:10px;">
          <span class="badge-tipo <?= $usuario['tipo'] ?>">
            <?= $esTrabajador ? '🔧 Prestador' : '👤 Cliente' ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Estadísticas -->
    <div class="stats-grid">
      <?php if ($esTrabajador): ?>
        <div class="stat-card">
          <div class="stat-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <polyline points="14 2 14 8 20 8"/>
            </svg>
          </div>
          <div class="stat-valor">0</div>
          <div class="stat-etiqueta">Publicaciones activas</div>
        </div>
        <div class="stat-card">
          <div class="stat-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
            </svg>
          </div>
          <div class="stat-valor">0</div>
          <div class="stat-etiqueta">Solicitudes recibidas</div>
        </div>
        <div class="stat-card">
          <div class="stat-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
            </svg>
          </div>
          <div class="stat-valor">—</div>
          <div class="stat-etiqueta">Calificación promedio</div>
        </div>
        <div class="stat-card">
          <div class="stat-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
          </div>
          <div class="stat-valor">0</div>
          <div class="stat-etiqueta">Trabajos completados</div>
        </div>
      <?php else: ?>
        <div class="stat-card">
          <div class="stat-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
          </div>
          <div class="stat-valor">0</div>
          <div class="stat-etiqueta">Búsquedas realizadas</div>
        </div>
        <div class="stat-card">
          <div class="stat-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            </svg>
          </div>
          <div class="stat-valor">0</div>
          <div class="stat-etiqueta">Solicitudes enviadas</div>
        </div>
        <div class="stat-card">
          <div class="stat-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
          </div>
          <div class="stat-valor">0</div>
          <div class="stat-etiqueta">Servicios contratados</div>
        </div>
        <div class="stat-card">
          <div class="stat-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
            </svg>
          </div>
          <div class="stat-valor">0</div>
          <div class="stat-etiqueta">Reseñas dejadas</div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Acciones rápidas -->
    <div class="seccion-titulo">Acciones rápidas</div>
    <div class="acciones-grid">
      <?php if ($esTrabajador): ?>
        <a href="#" class="accion-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
          </svg>
          Nueva publicación
        </a>
        <a href="#" class="accion-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
          </svg>
          Ver solicitudes
        </a>
        <a href="#" class="accion-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
          </svg>
          Mis reseñas
        </a>
      <?php else: ?>
        <a href="#" class="accion-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          Buscar servicio
        </a>
        <a href="#" class="accion-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          </svg>
          Mis solicitudes
        </a>
        <a href="#" class="accion-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
          </svg>
          Dejar reseña
        </a>
      <?php endif; ?>
      <a href="<?= APP_URL ?>/salir" class="accion-btn" style="color:#fca5a5;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Cerrar sesión
      </a>
    </div>

  </main>

</div><!-- /.dashboard-layout -->

<script src="<?= APP_URL ?>/public/app.js"></script>
</body>
</html>
