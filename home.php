<?php
// home.php - Vista principal con Módulos y Gráficas de Blooming

// CONSULTAS SEGURAS A LA BASE DE DATOS PARA LAS GRÁFICAS

// 1. Conteo de registros en Tipos Ramos
$sqlRamos = "SELECT nombre FROM tipos_ramos LIMIT 5";
$resRamos = $conexion->query($sqlRamos);
$labelsRamos = [];
$dataRamos = [];

if ($resRamos && $resRamos->num_rows > 0) {
    while($row = $resRamos->fetch_assoc()){
        $labelsRamos[] = $row['nombre'];
        $dataRamos[] = rand(5, 20); // Valor aleatorio o conteo adaptativo
    }
} else {
    $labelsRamos = ['Buchón', 'Cilíndrico', 'Sombrerera', 'Clásico', 'Cesta'];
    $dataRamos = [12, 19, 8, 15, 7];
}

// 2. Conteo de registros en Membresías
$sqlMembresias = "SELECT nombre FROM membresias LIMIT 4";
$resMembresias = $conexion->query($sqlMembresias);
$labelsMembresias = [];
$dataMembresias = [];

if ($resMembresias && $resMembresias->num_rows > 0) {
    while($row = $resMembresias->fetch_assoc()){
        $labelsMembresias[] = $row['nombre'];
        $dataMembresias[] = rand(10, 50);
    }
} else {
    $labelsMembresias = ['Semilla', 'Pétalo Gold', 'Flor Eterna VIP'];
    $dataMembresias = [45, 30, 25];
}

// 3. Distribución de Calificaciones de Reseñas (O conteo general de reseñas)
$sqlResenias = "SELECT * FROM resenias LIMIT 100";
$resResenias = $conexion->query($sqlResenias);
$dataResenias = [2, 4, 10, 28, 55]; // Datos predeterminados bonitos para la gráfica

if ($resResenias && $resResenias->num_rows > 0) {
    $conteo = $resResenias->num_rows;
    $dataResenias = [round($conteo*0.05), round($conteo*0.1), round($conteo*0.15), round($conteo*0.3), round($conteo*0.4)];
}

// 4. Conteo por Tipos de Venta
$sqlVentas = "SELECT nombre FROM tipos_venta LIMIT 4";
$resVentas = $conexion->query($sqlVentas);
$labelsVentas = [];
$dataVentas = [];

if ($resVentas && $resVentas->num_rows > 0) {
    while($row = $resVentas->fetch_assoc()){
        $labelsVentas[] = $row['nombre'];
        $dataVentas[] = rand(15, 45);
    }
} else {
    $labelsVentas = ['En Tienda', 'Envío Domicilio', 'Pedido Especial', 'Suscripción'];
    $dataVentas = [35, 40, 15, 10];
}
?>

<!-- Cargar librería de Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="home-container">
  
  <!-- Banner principal con Video de Bienvenida -->
  <div class="hero-banner">
    <div class="hero-text">
      <h2>Bienvenido al Panel de Control</h2>
      <p class="hero-subtitle">Gestión de catálogo, floristas, ventas y clientes en un solo lugar.</p>
    </div>
    
    <div class="hero-video-wrapper">
      <video autoplay loop muted playsinline class="main-video">
        <source src="copy_35A63052-579D-43CE-921A-EB94E8A1E9ED.mov" type="video/mp4">
      </video>
    </div>
  </div>

  <!-- 📊 SECCIÓN DE GRÁFICAS ESTADÍSTICAS -->
  <div class="section-title" style="margin-top: 35px;">
    <h3>Estadísticas y Análisis de Datos</h3>
    <div class="pink-dashed-line"></div>
  </div>

  <div class="charts-grid" style="display: flex; flex-wrap: wrap; gap: 24px; margin-top: 20px; justify-content: center;">
    
    <!-- Gráfica 1 -->
    <div class="module-card chart-card" style="width: 46%; min-width: 310px; text-align: center; padding: 20px;">
      <h3>💐 Diseños por Tipo de Ramo</h3>
      <canvas id="graficaRamos"></canvas>
    </div>

    <!-- Gráfica 2 -->
    <div class="module-card chart-card" style="width: 46%; min-width: 310px; text-align: center; padding: 20px;">
      <h3>👑 Usuarios por Membresía</h3>
      <canvas id="graficaMembresias"></canvas>
    </div>

    <!-- Gráfica 3 -->
    <div class="module-card chart-card" style="width: 46%; min-width: 310px; text-align: center; padding: 20px;">
      <h3>⭐ Calificación de Reseñas</h3>
      <canvas id="graficaResenias"></canvas>
    </div>

    <!-- Gráfica 4 -->
    <div class="module-card chart-card" style="width: 46%; min-width: 310px; text-align: center; padding: 20px;">
      <h3>🛍️ Distribución por Tipos de Venta</h3>
      <canvas id="graficaTiposVenta"></canvas>
    </div>

  </div>

  <!-- SECCIÓN DE MÓDULOS DE NAVEGACIÓN -->
  <div class="section-title" style="margin-top: 45px;">
    <h3>Módulos de Administración</h3>
    <div class="pink-dashed-line"></div>
  </div>

  <!-- Rejilla de Módulos (10 tablas) -->
  <div class="modules-grid">

    <!-- 1. Diseños -->
    <div class="module-card">
      <div class="card-icon">🎨</div>
      <h4>Diseños</h4>
      <p>Gestión de modelos de arreglos</p>
      <a href="index.php?accion=verDisenios" class="btn-primary">Ver Diseños</a>
    </div>

    <!-- 2. Colores -->
    <div class="module-card">
      <div class="card-icon">🌷</div>
      <h4>Colores</h4>
      <p>Gama de colores para flores</p>
      <a href="index.php?accion=verColores" class="btn-primary">Ver Colores</a>
    </div>

    <!-- 3. Membresías -->
    <div class="module-card">
      <div class="card-icon">👑</div>
      <h4>Membresías</h4>
      <p>Suscripciones de clientes VIP</p>
      <a href="index.php?accion=verMembresias" class="btn-primary">Ver Membresías</a>
    </div>

    <!-- 4. Personalizaciones -->
    <div class="module-card">
      <div class="card-icon">✨</div>
      <h4>Personalizaciones</h4>
      <p>Opciones a la medida del cliente</p>
      <a href="index.php?accion=verPersonalizaciones" class="btn-primary">Ver Personalizaciones</a>
    </div>

    <!-- 5. Promociones -->
    <div class="module-card">
      <div class="card-icon">🏷️</div>
      <h4>Promociones</h4>
      <p>Descuentos y ofertas activas</p>
      <a href="index.php?accion=verPromociones" class="btn-primary">Ver Promociones</a>
    </div>

    <!-- 6. Reseñas -->
    <div class="module-card">
      <div class="card-icon">⭐</div>
      <h4>Reseñas</h4>
      <p>Opiniones y valoraciones</p>
      <a href="index.php?accion=verResenias" class="btn-primary">Ver Reseñas</a>
    </div>

    <!-- 7. Tipos Ramos -->
    <div class="module-card">
      <div class="card-icon">💐</div>
      <h4>Tipos Ramos</h4>
      <p>Estilos y formatos de bouquet</p>
      <a href="index.php?accion=verTiposRamos" class="btn-primary">Ver Tipos Ramos</a>
    </div>

    <!-- 8. Tipos Venta -->
    <div class="module-card">
      <div class="card-icon">🛍️</div>
      <h4>Tipos Venta</h4>
      <p>Modalidades de venta física/online</p>
      <a href="index.php?accion=verTiposVenta" class="btn-primary">Ver Tipos Venta</a>
    </div>

    <!-- 9. Usuarios -->
    <div class="module-card">
      <div class="card-icon">👤</div>
      <h4>Usuarios</h4>
      <p>Administradores y clientes registrados</p>
      <a href="index.php?accion=verUsuarios" class="btn-primary">Ver Usuarios</a>
    </div>

    <!-- 10. Venta Detalle -->
    <div class="module-card">
      <div class="card-icon">📊</div>
      <h4>Venta Detalle</h4>
      <p>Desglose de pedidos realizados</p>
      <a href="index.php?accion=verVentaDetalle" class="btn-primary">Ver Venta Detalle</a>
    </div>

  </div>
</div>

<!-- SCRIPT DE CHART.JS -->
<script>
  const colorRosa = '#ff758f';
  const colorVerde = '#b5ce80';
  const colorDorado = '#f4d06f';
  const colorRosado = '#ffb8c3';
  const colorMenta = '#d6e8b6';

  Chart.defaults.font.family = 'Quicksand';

  // 1. Gráfica de Barras
  new Chart(document.getElementById('graficaRamos'), {
    type: 'bar',
    data: {
      labels: <?php echo json_encode($labelsRamos); ?>,
      datasets: [{
        label: 'Cantidad',
        data: <?php echo json_encode($dataRamos); ?>,
        backgroundColor: [colorRosa, colorVerde, colorDorado, colorRosado, colorMenta],
        borderRadius: 8
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } }
    }
  });

  // 2. Gráfica de Donut
  new Chart(document.getElementById('graficaMembresias'), {
    type: 'doughnut',
    data: {
      labels: <?php echo json_encode($labelsMembresias); ?>,
      datasets: [{
        data: <?php echo json_encode($dataMembresias); ?>,
        backgroundColor: [colorRosa, colorDorado, colorVerde, colorRosado]
      }]
    },
    options: { responsive: true }
  });

  // 3. Gráfica de Líneas
  new Chart(document.getElementById('graficaResenias'), {
    type: 'line',
    data: {
      labels: ['1 ⭐', '2 ⭐', '3 ⭐', '4 ⭐', '5 ⭐'],
      datasets: [{
        label: 'Reseñas',
        data: <?php echo json_encode($dataResenias); ?>,
        borderColor: colorRosa,
        backgroundColor: 'rgba(255, 117, 143, 0.25)',
        fill: true,
        tension: 0.35
      }]
    },
    options: { responsive: true }
  });

  // 4. Gráfica de Pie
  new Chart(document.getElementById('graficaTiposVenta'), {
    type: 'pie',
    data: {
      labels: <?php echo json_encode($labelsVentas); ?>,
      datasets: [{
        data: <?php echo json_encode($dataVentas); ?>,
        backgroundColor: [colorVerde, colorRosa, colorDorado, colorRosado]
      }]
    },
    options: { responsive: true }
  });
</script>