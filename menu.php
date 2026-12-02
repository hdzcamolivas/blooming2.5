<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blooming - Administración</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

<!-- Panel Flotante: Monedero + Interruptor de Tema -->
<div class="top-widgets-container">
  <!-- Botón de Modo Oscuro/Claro -->
  <button id="btn-theme" class="btn-tema-blooming" onclick="toggleTema()">
    <span id="icono-tema">🌙</span>
  </button>

  <!-- Contador Flotante de Monedas Blooming -->
  <div class="monedero-blooming" id="monedero">
    <span class="icono-monedero">🌸🪙</span>
    <span id="contador-monedas">0</span>
  </div>
</div>

<header class="header-blooming">
  <div class="top-bar">
    <div class="brand-container">
      
      <!-- Reproductor de video grande con opción de audio -->
      <div class="brand-video-banner">
        <video id="video-lily" autoplay loop muted playsinline class="video-hero">
          <source src="video.mp4" type="video/mp4">
          <source src="video.mov" type="video/quicktime">
          <source src="video.mov" type="video/mp4">
        </video>
        <!-- Botón para activar/desactivar la música -->
        <button id="btn-audio" class="btn-audio-flotante" onclick="toggleAudio()">🔊 Activar Música</button>
      </div>

      <div class="brand-titles">
        <h1>BLOOMING</h1>
        <p class="slogan">"Jardines efímeros para almas que renacen en pétalos"</p>
      </div>

    </div>
  </div>

  <nav class="main-nav">
    <ul>
      <li><a href="index.php">Inicio</a></li>

      <li>
        <a href="#">Diseños ▾</a>
        <ul>
          <li><a href="index.php?accion=verDisenios">Lista Diseños</a></li>
          <li><a href="index.php?accion=verFormularioDisenios">Formulario Diseños</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Colores ▾</a>
        <ul>
          <li><a href="index.php?accion=verColores">Lista Colores</a></li>
          <li><a href="index.php?accion=verFormularioColores">Formulario Colores</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Membresías ▾</a>
        <ul>
          <li><a href="index.php?accion=verMembresias">Lista Membresías</a></li>
          <li><a href="index.php?accion=verFormularioMembresias">Formulario Membresías</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Personalizaciones ▾</a>
        <ul>
          <li><a href="index.php?accion=verPersonalizaciones">Lista Personalizaciones</a></li>
          <li><a href="index.php?accion=verFormularioPersonalizaciones">Formulario Personalizaciones</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Promociones ▾</a>
        <ul>
          <li><a href="index.php?accion=verPromociones">Lista Promociones</a></li>
          <li><a href="index.php?accion=verFormularioPromociones">Formulario Promociones</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Reseñas ▾</a>
        <ul>
          <li><a href="index.php?accion=verResenias">Lista Reseñas</a></li>
          <li><a href="index.php?accion=verFormularioResenias">Formulario Reseñas</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Tipos Ramos ▾</a>
        <ul>
          <li><a href="index.php?accion=verTiposRamos">Lista Tipos Ramos</a></li>
          <li><a href="index.php?accion=verFormularioTiposRamos">Formulario Tipos Ramos</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Tipos Venta ▾</a>
        <ul>
          <li><a href="index.php?accion=verTiposVenta">Lista Tipos Venta</a></li>
          <li><a href="index.php?accion=verFormularioTiposVenta">Formulario Tipos Venta</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Usuarios ▾</a>
        <ul>
          <li><a href="index.php?accion=verUsuarios">Lista Usuarios</a></li>
          <li><a href="index.php?accion=verFormularioUsuarios">Formulario Usuarios</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Venta Detalle ▾</a>
        <ul>
          <li><a href="index.php?accion=verVentaDetalle">Lista Venta Detalle</a></li>
          <li><a href="index.php?accion=verFormularioVentaDetalle">Formulario Venta Detalle</a></li>
        </ul>
      </li>
    </ul>
  </nav>
</header>

<main class="main-content">

<!-- Scripts del Sistema (Modo Oscuro + Monedas + Audio) -->
<script>
  // Control de Tema Claro / Oscuro
  const temaGuardado = localStorage.getItem('temaBlooming');
  const iconoTema = document.getElementById('icono-tema');

  if (temaGuardado === 'dark') {
    document.body.classList.add('dark-mode');
    if (iconoTema) iconoTema.innerText = '☀️';
  }

  function toggleTema() {
    document.body.classList.toggle('dark-mode');
    const esOscuro = document.body.classList.contains('dark-mode');
    
    localStorage.setItem('temaBlooming', esOscuro ? 'dark' : 'light');
    iconoTema.innerText = esOscuro ? '☀️' : '🌙';
  }

  // Control de Audio del Video
  function toggleAudio() {
    const video = document.getElementById('video-lily');
    const btn = document.getElementById('btn-audio');

    if (video.muted) {
      video.muted = false;
      btn.innerText = '🔇 Silenciar';
      btn.classList.add('audio-activo');
    } else {
      video.muted = true;
      btn.innerText = '🔊 Activar Música';
      btn.classList.remove('audio-activo');
    }
  }

  // Lógica de Monedas y Pétalos Interactivas
  let monedas = parseInt(localStorage.getItem('monedasBlooming')) || 0;
  const contadorElemento = document.getElementById('contador-monedas');
  const monedero = document.getElementById('monedero');
  
  if (contadorElemento) contadorElemento.innerText = monedas;

  function sumarMoneda() {
    monedas++;
    localStorage.setItem('monedasBlooming', monedas);
    if (contadorElemento) contadorElemento.innerText = monedas;

    if (monedero) {
      monedero.classList.add('monedero-pop');
      setTimeout(() => monedero.classList.remove('monedero-pop'), 300);
    }
  }

  function crearPetalo() {
    const petalo = document.createElement('div');
    petalo.classList.add('petalo-flotante');
    
    const elementos = ['🌸', '🌸', '🌺', '🍃', '🦋', '✨', '🌷'];
    petalo.innerText = elementos[Math.floor(Math.random() * elementos.length)];
    
    petalo.style.left = Math.random() * 96 + 'vw';
    
    const tamano = Math.random() * 14 + 18;
    petalo.style.fontSize = tamano + 'px';
    
    const duracion = Math.random() * 4 + 4;
    petalo.style.animationDuration = duracion + 's';
    petalo.style.opacity = Math.random() * 0.75 + 0.35;

    const atrapar = (e) => {
      e.stopPropagation();
      sumarMoneda();
      
      const flotante = document.createElement('span');
      flotante.classList.add('mas-uno');
      flotante.innerText = '+1 🪙';
      flotante.style.left = petalo.style.left;
      flotante.style.top = petalo.getBoundingClientRect().top + 'px';
      document.body.appendChild(flotante);
      
      setTimeout(() => flotante.remove(), 800);
      petalo.remove();
    };

    petalo.addEventListener('mouseover', atrapar);
    petalo.addEventListener('click', atrapar);

    document.body.appendChild(petalo);

    setTimeout(() => {
      if (petalo.parentNode) {
        petalo.remove();
      }
    }, duracion * 1000);
  }

  setInterval(crearPetalo, 350);
</script>