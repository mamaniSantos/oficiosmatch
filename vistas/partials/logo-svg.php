<svg width="82" height="82" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img">
  <title>Logo Oficios Match</title>
  <defs>
    <linearGradient id="romboFill" x1="0" y1="0" x2="120" y2="120" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#1E2D4E"/>
      <stop offset="100%" stop-color="#0F1929"/>
    </linearGradient>
    <linearGradient id="cascoTop" x1="30" y1="30" x2="90" y2="60" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#FDE68A"/>
      <stop offset="45%" stop-color="#F59E0B"/>
      <stop offset="100%" stop-color="#B45309"/>
    </linearGradient>
    <linearGradient id="cascoBrim" x1="20" y1="62" x2="100" y2="72" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#92400E"/>
      <stop offset="50%" stop-color="#D97706"/>
      <stop offset="100%" stop-color="#92400E"/>
    </linearGradient>
    <linearGradient id="cascoShine" x1="38" y1="32" x2="55" y2="48" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#FEF9C3" stop-opacity=".7"/>
      <stop offset="100%" stop-color="#FDE68A" stop-opacity="0"/>
    </linearGradient>
    <linearGradient id="metalDark" x1="0" y1="0" x2="0" y2="1" gradientUnits="objectBoundingBox">
      <stop offset="0%" stop-color="#94A3B8"/>
      <stop offset="100%" stop-color="#475569"/>
    </linearGradient>
    <linearGradient id="metalHead" x1="0" y1="0" x2="1" y2="0" gradientUnits="objectBoundingBox">
      <stop offset="0%" stop-color="#CBD5E1"/>
      <stop offset="50%" stop-color="#E2E8F0"/>
      <stop offset="100%" stop-color="#94A3B8"/>
    </linearGradient>
    <linearGradient id="screwGrad" x1="0" y1="0" x2="1" y2="0" gradientUnits="objectBoundingBox">
      <stop offset="0%" stop-color="#F97316"/>
      <stop offset="100%" stop-color="#EA580C"/>
    </linearGradient>
    <filter id="sombra" x="-10%" y="-10%" width="120%" height="130%">
      <feDropShadow dx="0" dy="3" stdDeviation="3" flood-color="#000" flood-opacity=".45"/>
    </filter>
    <clipPath id="romboClip">
      <polygon points="60,6 114,60 60,114 6,60"/>
    </clipPath>
  </defs>

  <!-- Rombo base -->
  <polygon points="60,4 116,60 60,116 4,60" fill="url(#romboFill)" stroke="#F97316" stroke-width="2.5"/>

  <!-- Contenido interior clipeado al rombo -->
  <g clip-path="url(#romboClip)" filter="url(#sombra)">

    <!-- Casco: domo -->
    <path d="M29 63 Q29 36 60 32 Q91 36 91 63 Z" fill="url(#cascoTop)"/>
    <!-- Casco: ala/borde inferior -->
    <path d="M30 63 Q30 58 60 57 Q90 58 90 63 L93 67 Q60 72 27 67 Z" fill="url(#cascoBrim)"/>
    <!-- Casco: franja central -->
    <rect x="50" y="63" width="20" height="4" rx="2" fill="#92400E" opacity=".5"/>
    <!-- Casco: brillo -->
    <ellipse cx="47" cy="43" rx="9" ry="6" fill="url(#cascoShine)" opacity=".6"/>

    <!-- Llave inglesa izquierda (metálica) -->
    <g transform="translate(60,86) rotate(-42)">
      <rect x="-3.5" y="-20" width="7" height="24" rx="3" fill="url(#metalDark)"/>
      <rect x="-1.5" y="-20" width="2" height="24" fill="#CBD5E1" opacity=".3"/>
      <rect x="-8" y="-28" width="16" height="10" rx="2.5" fill="url(#metalHead)"/>
      <rect x="-8" y="-28" width="16" height="2" rx="1" fill="#E2E8F0" opacity=".6"/>
      <rect x="-8" y="-20" width="16" height="2" fill="#475569"/>
      <rect x="-3" y="-36" width="6" height="10" rx="1.5" fill="#94A3B8"/>
      <rect x="-2" y="-36" width="2" height="10" fill="#CBD5E1" opacity=".4"/>
    </g>

    <!-- Destornillador derecho (naranja) -->
    <g transform="translate(60,86) rotate(42)">
      <rect x="-3" y="-20" width="6" height="22" rx="2.5" fill="#B45309"/>
      <rect x="-1" y="-20" width="2" height="22" fill="#FDE68A" opacity=".35"/>
      <rect x="-3" y="-28" width="6" height="10" rx="1.5" fill="url(#screwGrad)"/>
      <rect x="-1.5" y="-28" width="3" height="1.5" rx=".5" fill="#FED7AA" opacity=".6"/>
      <rect x="-1.5" y="-25" width="3" height="1.5" rx=".5" fill="#FED7AA" opacity=".4"/>
      <polygon points="0,-18 -2.5,-14 2.5,-14" fill="#94A3B8"/>
      <rect x="-1" y="-14" width="2" height="6" fill="#94A3B8"/>
      <polygon points="-2,-8 2,-8 1,-6 -1,-6" fill="#CBD5E1"/>
    </g>

    <!-- Pivote central -->
    <circle cx="60" cy="86" r="4" fill="#1E2D4E" stroke="#F97316" stroke-width="1.5"/>
    <circle cx="60" cy="86" r="1.5" fill="#F97316"/>

  </g>

  <!-- Borde naranja del rombo (encima del contenido) -->
  <polygon points="60,4 116,60 60,116 4,60" fill="none" stroke="#F97316" stroke-width="2.5"/>
  <!-- Halo naranja exterior -->
  <polygon points="60,4 116,60 60,116 4,60" fill="none" stroke="rgba(249,115,22,.15)" stroke-width="8"/>
</svg>
