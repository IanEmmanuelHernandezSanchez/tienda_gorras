<?php
// Iniciar la sesión en la PRIMERA línea
session_start(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Producto</title>
  
  <link rel="stylesheet" href="css/style.css">
  
  </head>
<body>

    <header>
        <a href="0_Inicio.php"><img class="logo" src="LogoGorra.png" alt="LogoGorra"></a>
        <nav class="header-actions">
            <a href="0_Inicio.php">Inicio</a>
            <a href="3_Catalago.php">Catalago</a>
            <div class.searchbar">
                <input id.searchInput" placeholder="Buscar productos..." />
                <button id="clearSearch" title="Limpiar">✕</button>
            </div>
            <span class="cart-icon">🛒</span> 

            <?php if (isset($_SESSION['cliente_id'])): ?>
                
                <span class="welcome-msg">
                    ¡Hola, <?php echo htmlspecialchars($_SESSION['cliente_nombre']); ?>!
                </span>
                <a href="backend/logout.php"><button class="btn-register">Cerrar Sesión</button></a>

            <?php else: ?>

                <a href="2_Login.html"><button id="signin">Iniciar Sesión</button></a>
                <a href="1_Registro.html"><button class="btn-register">Registrar</button></a>

            <?php endif; ?>
        </nav>
    </header>

  <div id="producto">
      </div>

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

  <script>
    // 1. Obtener el ID de la URL
    const params = new URLSearchParams(window.location.search);
    const id = parseInt(params.get("id"));
    const cont = document.getElementById("producto");

    if (!id) {
        cont.innerHTML = "<p>Producto no encontrado (ID no válido).</p>";
    } else {
        
        // 2. Llamar al NUEVO script de backend (no a 'products.json')
        fetch(`backend/4_GetProducto.php?id=${id}`)
          .then(res => {
              if (!res.ok) { throw new Error(`Error ${res.status}`); }
              return res.json();
          })
          .then(result => {

            // 3. Revisar si el backend dijo 'success'
            if (result.status === 'success') {
                const prod = result.data; // El producto está en 'result.data'
                
                // 4. Dibujar el HTML (Usando tu HTML y CSS)
                cont.innerHTML = `
                  <div class="producto">
                    <img src="${prod.image}" alt="${prod.title}">
                    <div>
                      <h2>${prod.title}</h2>
                      <p>Categoría: ${prod.category}</p>
                      <p><strong>$${prod.price.toLocaleString('es-MX')}</strong></p>
                      <p>${prod.description || "Sin descripción disponible."}</p>
                      <label>Cantidad:</label>
                      <input type="number" value="1" min="1" max="${prod.stock}">
                      <button>🛒 Añadir al carrito</button>
                      <p class="small">${prod.stock} disponibles</p>
                    </div>
                  </div>

                  <div class="reviews">
                    <h3>Valoraciones</h3>
                    ${
                      (prod.reviews && prod.reviews.length)
                        ? prod.reviews.map(r => `
                          <div class="review-card">
                            <strong>${r.name}</strong> ⭐${r.rating}<br>
                            <p>${r.comment}</p>
                          </div>
                        `).join("")
                        : "<p>Sin reseñas disponibles.</p>"
                    }
                  </div>
                  
                  `;
            } else {
                // 4b. Mostrar el error del backend
                cont.innerHTML = `<p>${result.message}</p>`;
            }
          })
          .catch(err => {
              console.error("Error de fetch:", err);
              cont.innerHTML = "<p>Error al cargar el producto. Revisa la consola.</p>";
          });
    }
  </script>
</body>
</html>