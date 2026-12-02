<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blooming - Panel de Administración</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

  <header>
    <div class="top-bar">
      <div class="brand">
        <h1>🌸 BLOOMING</h1>
        <p>"Jardines efímeros para almas que renacen en pétalos"</p>
      </div>
    </div>

    <!-- Menú Dinámico para TODAS las tablas de la base de datos -->
    <nav class="main-nav">
      <ul>
        <li><a href="index.php">Inicio</a></li>
        
        <li>
          <a href="#">Diseños ▾</a>
          <ul>
            <li><a href="index.php?accion=verDiseños">Lista Diseños</a></li>
            <li><a href="index.php?accion=formDiseños">Formulario Diseños</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Colores ▾</a>
          <ul>
            <li><a href="index.php?accion=verColores">Lista Colores</a></li>
            <li><a href="index.php?accion=formColores">Formulario Colores</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Membresías ▾</a>
          <ul>
            <li><a href="index.php?accion=verMembresias">Lista Membresías</a></li>
            <li><a href="index.php?accion=formMembresias">Formulario Membresías</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Personalizaciones ▾</a>
          <ul>
            <li><a href="index.php?accion=verPersonalizaciones">Lista Personalizaciones</a></li>
            <li><a href="index.php?accion=formPersonalizaciones">Formulario Personalizaciones</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Promociones ▾</a>
          <ul>
            <li><a href="index.php?accion=verPromociones">Lista Promociones</a></li>
            <li><a href="index.php?accion=formPromociones">Formulario Promociones</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Reseñas ▾</a>
          <ul>
            <li><a href="index.php?accion=verReseñas">Lista Reseñas</a></li>
            <li><a href="index.php?accion=formReseñas">Formulario Reseñas</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Tipos Ramos ▾</a>
          <ul>
            <li><a href="index.php?accion=verTiposRamos">Lista Tipos Ramos</a></li>
            <li><a href="index.php?accion=formTiposRamos">Formulario Tipos Ramos</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Tipos Venta ▾</a>
          <ul>
            <li><a href="index.php?accion=verTiposVenta">Lista Tipos Venta</a></li>
            <li><a href="index.php?accion=formTiposVenta">Formulario Tipos Venta</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Usuarios ▾</a>
          <ul>
            <li><a href="index.php?accion=verUsuarios">Lista Usuarios</a></li>
            <li><a href="index.php?accion=formUsuarios">Formulario Usuarios</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Venta Detalle ▾</a>
          <ul>
            <li><a href="index.php?accion=verVentaDetalle">Lista Venta Detalle</a></li>
            <li><a href="index.php?accion=formVentaDetalle">Formulario Venta Detalle</a></li>
          </ul>
        </li>
      </ul>
    </nav>
  </header>

  <main class="container">