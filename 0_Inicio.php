<?php
// ¡Importante! Iniciar la sesión en la PRIMERA línea
session_start(); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CapStore - Tienda de Gorras</title>

  <link rel="stylesheet" href="css/style.css">

</head>
<body>

  <!-- HEADER -->
<header>
        <a href="0_Inicio.php"><img class="logo" src="LogoGorra.png" alt="LogoGorra"></a>
        <nav class="header-actions">
            <a href="0_Inicio.php">Inicio</a> 
            <a href="3_Catalago.php">Catalago</a>
            <input type="search" placeholder=" 🔍 Buscar...">
            <span class="cart-icon">🛒</span> 

            <?php if (isset($_SESSION['cliente_id'])): ?>
                
                <span class="welcome-msg">
                    ¡Hola, <?php echo htmlspecialchars($_SESSION['cliente_nombre']); ?>!
                </span>
                <a href="backend/0_1_Logout.php"><button class="btn-register">Cerrar Sesión</button></a>

            <?php else: ?>

                <a href="2_Login.html"><button id="signin">Iniciar Sesión</button></a>
                <a href="1_Registro.html"><button class="btn-register">Registrar</button></a>

            <?php endif; ?>

        </nav>
    </header>
  <!-- HERO -->
  <section class="hero">
    <h1>Explora la Nueva Colección 2025</h1>
    <p>Encuentra la gorra perfecta para tu estilo</p>
    <a href=""><button type="button">Ver ahora</button></a>
  </section>

  <!-- CATEGORÍAS -->
  <section class="categorias">
    <h2>Categorías</h2>
    <p style="margin-bottom: 40px;">Elige tu estilo favorito</p>
    <div class="cat-grid">
      
      <div class="cat">
        <img src="img/Foto_Accesorios (5).webp" alt=" " class="img_categorias">
        <h3>Planas</h3>
        <p class="p_categorias">Modelos clásicos para un look urbano y moderno.</p>
      </div>
      
      <div class="cat">
        <img src="img/Foto_Accesorios (3).webp" alt="" class="img_categorias">
        <h3>Snapback</h3>
        <p class="p_categorias">El ajuste perfecto con estilo retro y auténtico.</p>
      </div>
      
      <div class="cat">
        <img src="img/Foto_Accesorios (2).webp" alt="" class="img_categorias">
        <h3>Trucker</h3>
        <p class="p_categorias">Diseños ventilados ideales para el día a día.</p>
      </div>
      
      <div class="cat">
        <img src="img/Foto_Accesorios (7).webp" alt="" class="img_categorias">
        <h3>Edición Especial</h3>
        <p class="p_categorias">Gorras únicas y limitadas, para los coleccionistas.</p>
      </div>
      
      <div class="cat">
        <img src="img/Foto_Accesorios (6).webp" alt="" class="img_categorias">
        <h3>Más vendidas</h3>
        <p class="p_categorias">Las gorras más vendidas.</p>
      </div>
      
      <div class="cat">
        <img src="img/Foto_Accesorios (1).webp" alt="" class="img_categorias">
        <h3>Accesorios</h3>
        <p class="p_categorias">Listos para combinar con tu estilo.</p>
      </div>
   
    </div>
  </section>


  <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Ubicación</h3>
                <p>Mario B Remes entre</p>
                <p>Av. Miguel Aleman y Av. Lafragua</p>
                <p>Veracruz Ver.</p>
            </div>
            
            <div class="footer-section">
                <h3>Contacto</h3>
                <a href="mailto:Contacto@empresa.com.mx">Contacto@empresa.com.mx</a>
                <a href="#"> 📱 +52 2293217535  </a>
                <a href="#"> ☎️ 2948912649</a>
            </div>
            
            <div class="footer-section">
                <h3>Enlaces</h3>
                <a href="#">Términos de uso</a>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
            </div>
        </div>
    </footer>

</body>
</html>
