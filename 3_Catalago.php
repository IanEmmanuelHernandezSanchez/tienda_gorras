<?php
// CAMBIO 1: Iniciar la sesión en la PRIMERA línea
session_start(); 
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Tienda - Catálogo dinámico</title>
    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
      
    <header>
        <a href="0_Inicio.php"><img class="logo" src="LogoGorra.png" alt="LogoGorra"></a>
        <nav class="header-actions">
            <a href="0_Inicio.php">Inicio</a>
            <a href="3_Catalago.php">Catalago</a>
            
            <div class="searchbar">
                <input id="searchInput" placeholder="Buscar productos..." />
                <button id="clearSearch" title="Limpiar">✕</button>
            </div>
            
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

    <div class="container">
        <div class="layout">
            <aside class="sidebar">
                <div class="filter-group">
                    <h4>Categorías</h4>
                    <div class="checkbox-list" id="categoryFilters"></div>
                </div>

                <div class="filter-group">
                    <h4>Color</h4>
                    <div class="checkbox-list" id="colorFilters"></div>
                </div>
                <div class="filter-group">
                    <h4>Talla</h4>
                    <div class="checkbox-list" id="sizeFilters"></div>
                </div>

                <div class="filter-group">
                    <h4>Precio</h4>
                    <div class="range-row">
                        <input id="minPrice" type="number" placeholder="Min" style="width:100%;" />
                        <input id="maxPrice" type="number" placeholder="Max" style="width:100%;" />
                    </div>
                </div>

                <div style="min-width:160px;text-align:left" class="filter-group">
                    <h4>Ordenar por</h4>
                    <select id="sortSelect" aria-label="Ordenar">
                        <option value="new">Más nuevos</option>
                        <option value="price-asc">Precio: menor a mayor</option>
                        <option value="price-desc">Precio: mayor a menor</option>
                    </select>
                </div>

                <div style="margin-top:8px;text-align:center">
                    <button id="applyPrice" class="page-btn">Aplicar</button>
                    <button id="resetFilters" class="page-btn">Reset</button>
                </div>
            </aside>

            <main>
                <div class="controls">
                    <div class="small" id="resultsCount">0 productos</div>
                    <div class="tag-buttons">
                        <button data-tag="new">Nuevo</button>
                        <button data-tag="on-sale">En oferta</button>
                        <button id="clearTags">Limpiar tags</button>
                    </div>
                </div>
                <section class="grid" id="productsGrid">
                    </section>
                <div class="pagination" id="pagination"></div>
            </main>
        </div>
    </div>
    
    <footer>
        </footer>

<script>
// ===================================================
// 1. ESTADO Y VARIABLES GLOBALES
// ===================================================
let allProducts = [];

const state = {
  query: '',
  category: new Set(),
  color: new Set(),
  size: new Set(),
  minPrice: null,
  maxPrice: null,
  tag: null,
  sort: 'new',
  page: 1,
  perPage: 6
};

// ===================================================
// 2. REFERENCIAS AL DOM
// ===================================================
const categoryFiltersEl = document.getElementById('categoryFilters');
const colorFiltersEl = document.getElementById('colorFilters');
const sizeFiltersEl = document.getElementById('sizeFilters');
const productsGrid = document.getElementById('productsGrid');
const resultsCount = document.getElementById('resultsCount');
const paginationEl = document.getElementById('pagination');
const searchInput = document.getElementById('searchInput');
const clearSearch = document.getElementById('clearSearch');
const sortSelect = document.getElementById('sortSelect');
const minPriceInput = document.getElementById('minPrice');
const maxPriceInput = document.getElementById('maxPrice');
const applyPriceBtn = document.getElementById('applyPrice');
const resetFiltersBtn = document.getElementById('resetFilters');
const clearTagsBtn = document.getElementById('clearTags');

// ===================================================
// 3. FUNCIONES DE RENDERIZADO Y FILTROS
// (Aquí estaban las funciones que te faltaban)
// ===================================================

// Inicializar filtros únicos desde productos
function getUniqueValues(key) {
  const s = new Set();
  allProducts.forEach(p => {
    const v = p[key];
    if (Array.isArray(v)) v.forEach(x => s.add(x));
    else if (v != null) s.add(v);
  });
  return [...s].sort();
}

// Construir los checkboxes de la barra lateral
function buildFilterCheckboxes() {
  // Categorias (de la BD)
  const cats = getUniqueValues('category');
  categoryFiltersEl.innerHTML = cats.map(c => `
    <label><input type="checkbox" value="${c}"> ${c}</label>
  `).join('');

  // Colores (vacío, porque no está en la BD)
  const cols = getUniqueValues('colors');
  colorFiltersEl.innerHTML = cols.map(c => `
    <label><input type="checkbox" value="${c}"> ${c}</label>
  `).join('');

  // Tallas (vacío, porque no está en la BD)
  const sizes = getUniqueValues('sizes');
  sizeFiltersEl.innerHTML = sizes.map(s => `
    <label><input type="checkbox" value="${s}"> ${s}</label>
  `).join('');

  // Asignar eventos a los checkboxes
  categoryFiltersEl.querySelectorAll('input[type=checkbox]').forEach(cb => {
    cb.addEventListener('change', e => {
      if (e.target.checked) state.category.add(e.target.value); else state.category.delete(e.target.value);
      state.page = 1; applyFilters();
    });
  });
  colorFiltersEl.querySelectorAll('input[type=checkbox]').forEach(cb => {
    cb.addEventListener('change', e => {
      if (e.target.checked) state.color.add(e.target.value); else state.color.delete(e.target.value);
      state.page = 1; applyFilters();
    });
  });
  sizeFiltersEl.querySelectorAll('input[type=checkbox]').forEach(cb => {
    cb.addEventListener('change', e => {
      if (e.target.checked) state.size.add(e.target.value); else state.size.delete(e.target.value);
      state.page = 1; applyFilters();
    });
  });
}

// Renderizar las tarjetas de producto
function renderProducts(list) {
  productsGrid.innerHTML = '';
  if (list.length === 0) {
    productsGrid.innerHTML = '<div class="small muted">No se encontraron productos.</div>';
    return;
  }
  
  list.forEach(p => {
    const el = document.createElement('article');
    el.className = 'card';
    
    // VERSIÓN CORREGIDA: Muestra solo los datos que SÍ tenemos de la BD
    el.innerHTML = `
      <div class="thumb"><img src="${p.image}" alt="${escapeHtml(p.title)}" loading="lazy"></div>
      <div class="title">${escapeHtml(p.title)}</div>
      <div class="small muted">${escapeHtml(p.category)}</div>
      <div style="display:flex;justify-content:space-between;align-items:center">
        <div class="price">$${formatNumber(p.price)}</div>
      </div>
    `;

    el.addEventListener('click', () => {
      // TODO: Esto apunta a '5. Producto.html', que aún no hemos hecho
      window.location.href = `4_Producto.php?id=${p.id}`; 
    });

    productsGrid.appendChild(el);
  });
}

// Funciones Utilitarias
function escapeHtml(text) {
  return String(text).replace(/[&<>"']/g, function(m) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m]; });
}
function formatNumber(n) { return n.toLocaleString('es-MX'); }

// Función central de filtrado
function applyFilters() {
  let res = allProducts.slice();

  // Búsqueda
  const q = state.query.trim().toLowerCase();
  if (q.length > 0) {
    res = res.filter(p => (p.title + ' ' + p.category).toLowerCase().includes(q));
  }

  // Categoría
  if (state.category.size > 0) {
    res = res.filter(p => Array.from(state.category).some(cat => p.category === cat));
  }
  // Color
  if (state.color.size > 0) {
    res = res.filter(p => p.colors && p.colors.some(c => state.color.has(c)));
  }
  // Size
  if (state.size.size > 0) {
    res = res.filter(p => p.sizes && p.sizes.some(s => state.size.has(s)));
  }
  // Tag
  if (state.tag) {
    res = res.filter(p => p.tags && p.tags.includes(state.tag));
  }
  // Price
  if (state.minPrice != null) {
    res = res.filter(p => p.price >= state.minPrice);
  }
  if (state.maxPrice != null) {
    res = res.filter(p => p.price <= state.maxPrice);
  }

  // Ordenado
  if (state.sort === 'price-asc') res.sort((a, b) => a.price - b.price);
  else if (state.sort === 'price-desc') res.sort((a, b) => b.price - a.price);
  else res.sort((a, b) => b.id - a.id); // "new": id descending

  // Paginación
  const total = res.length;
  const start = (state.page - 1) * state.perPage;
  const pageItems = res.slice(start, start + state.perPage);

  // Render
  resultsCount.textContent = `${total} producto${total !== 1 ? 's' : ''}`;
  renderProducts(pageItems);
  renderPagination(total);
}

// Renderizar la paginación
function renderPagination(total) {
  const pages = Math.ceil(total / state.perPage) || 1;
  paginationEl.innerHTML = '';
  // prev
  const prev = document.createElement('button');
  prev.className = 'page-btn';
  prev.textContent = '◀';
  prev.disabled = state.page === 1;
  prev.addEventListener('click', () => { state.page = Math.max(1, state.page - 1); applyFilters(); });
  paginationEl.appendChild(prev);

  // páginas (limitar a ventana)
  const win = 5;
  let start = Math.max(1, state.page - Math.floor(win / 2));
  let end = Math.min(pages, start + win - 1);
  if (end - start < win - 1) start = Math.max(1, end - win + 1);

  for (let i = start; i <= end; i++) {
    const b = document.createElement('button');
    b.className = 'page-btn';
    b.textContent = i;
    if (i === state.page) { b.style.fontWeight = '700'; b.style.background = '#eee'; }
    b.addEventListener('click', () => { state.page = i; applyFilters(); });
    paginationEl.appendChild(b);
  }

  // next
  const next = document.createElement('button');
  next.className = 'page-btn';
  next.textContent = '▶';
  next.disabled = state.page === pages;
  next.addEventListener('click', () => { state.page = Math.min(pages, state.page + 1); applyFilters(); });
  paginationEl.appendChild(next);
}

// ===================================================
// 4. ASIGNACIÓN DE EVENTOS (EVENT LISTENERS)
// ===================================================

let searchTimeout;
searchInput.addEventListener('input', e => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    state.query = e.target.value;
    state.page = 1;
    applyFilters();
  }, 250);
});
clearSearch.addEventListener('click', () => { searchInput.value = ''; state.query = ''; applyFilters(); });

sortSelect.addEventListener('change', e => {
  state.sort = e.target.value;
  applyFilters();
});

applyPriceBtn.addEventListener('click', () => {
  const min = parseFloat(minPriceInput.value);
  const max = parseFloat(maxPriceInput.value);
  state.minPrice = Number.isFinite(min) ? min : null;
  state.maxPrice = Number.isFinite(max) ? max : null;
  state.page = 1;
  applyFilters();
});

resetFiltersBtn.addEventListener('click', () => {
  state.category.clear(); state.color.clear(); state.size.clear();
  state.minPrice = null; state.maxPrice = null; state.tag = null;
  minPriceInput.value = ''; maxPriceInput.value = '';
  document.querySelectorAll('.sidebar input[type=checkbox]').forEach(cb => cb.checked = false);
  applyFilters();
});

document.querySelectorAll('.tag-buttons button[data-tag]').forEach(btn => {
  btn.addEventListener('click', () => { state.tag = btn.dataset.tag; state.page = 1; applyFilters(); });
});
clearTagsBtn.addEventListener('click', () => { state.tag = null; applyFilters(); });

// ===================================================
// 5. INICIALIZACIÓN (Función 'init' y arranque)
// ===================================================

function init() {
  buildFilterCheckboxes();
  applyFilters();
}

// ARRANQUE: Cargar productos desde el Backend
fetch("backend/3_GetProductos.php")
  .then(r => {
      if (!r.ok) { // Si el servidor dio un error 404 o 500
          throw new Error(`Error ${r.status}: ${r.statusText}`);
      }
      return r.json();
  })
  .then(data => {
    if (data.error) {
      console.error("Error desde el backend:", data.error);
      productsGrid.innerHTML = '<div class="small muted">Error al cargar productos (PHP).</div>';
      return;
    }
    allProducts = data;
    console.log("Productos cargados desde la BD:", allProducts);
    
    // ¡AQUÍ ESTÁ LA CLAVE! AHORA 'init' SÍ ESTÁ DEFINIDO
    init(); 
  })
  .catch(err => {
    // Esto se activa si el fetch falla (ej. 404) o si el .then() de arriba falla
    console.error("Error al contactar el backend:", err);
    productsGrid.innerHTML = '<div class="small muted">Error de conexión. Revisa la consola.</div>';
  });
</script>
</body>
</html>