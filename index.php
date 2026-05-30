<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETArduinos - Tienda de Electrónica</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f5f5f5;
            color: #1a1a1a;
        }
        .header {
            background: #1a1a1a;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo { font-size: 24px; font-weight: 700; color: white; }
        .logo span { color: #e31e24; }
        .cart-icon {
            background: #333;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
        }
        .nav {
            background: white;
            padding: 12px 40px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            gap: 30px;
        }
        .nav a {
            color: #666;
            text-decoration: none;
            cursor: pointer;
            font-weight: 500;
            padding: 5px 0;
        }
        .nav a.active {
            color: #e31e24;
            border-bottom: 2px solid #e31e24;
        }
        .hero {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: white;
            padding: 60px 40px;
            text-align: center;
        }
        .hero h1 { font-size: 42px; margin-bottom: 12px; }
        .hero p { font-size: 18px; opacity: 0.9; }
        .section {
            display: none;
            padding: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }
        .section.active { display: block; }
        .section-title { font-size: 28px; margin-bottom: 30px; color: #1a1a1a; }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            text-align: center;
            margin-top: 20px;
        }
        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .feature-card h3 { color: #e31e24; margin: 15px 0 8px; }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
        }
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            border: 1px solid #eee;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .product-image {
            background: #fafafa;
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 55px;
        }
        .product-info { padding: 20px; }
        .product-title { font-size: 16px; font-weight: 600; margin-bottom: 8px; }
        .product-price { font-size: 22px; font-weight: 700; color: #e31e24; }
        .product-price::before { content: "Q "; font-size: 14px; }
        .product-stock { color: #888; font-size: 13px; margin-top: 8px; }
        .about-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        .footer {
            background: #1a1a1a;
            color: #888;
            text-align: center;
            padding: 30px;
            margin-top: 40px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            border-radius: 24px;
            max-width: 500px;
            width: 90%;
            padding: 30px;
            position: relative;
            text-align: center;
        }
        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
        }
        .modal-price { font-size: 32px; font-weight: 700; color: #e31e24; margin: 15px 0; }
        .modal-price::before { content: "Q "; font-size: 18px; }
        .modal-stock { color: #22c55e; margin: 10px 0; }
        .qty-selector {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin: 25px 0;
        }
        .qty-btn {
            background: #f0f0f0;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
        }
        .qty { font-size: 22px; font-weight: 600; }
        .add-to-cart-btn {
            background: #1a1a1a;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 40px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: 600;
        }

        /* Carrito */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -450px;
            width: 450px;
            height: 100%;
            background: white;
            box-shadow: -4px 0 20px rgba(0,0,0,0.1);
            transition: right 0.3s;
            z-index: 1002;
            display: flex;
            flex-direction: column;
        }
        .cart-sidebar.open { right: 0; }
        .cart-header {
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-items {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .cart-item-info h4 { margin-bottom: 5px; }
        .cart-item-price { color: #e31e24; font-weight: 600; }
        .cart-footer {
            padding: 20px;
            border-top: 1px solid #e0e0e0;
        }
        .cart-total {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .checkout-btn {
            background: #e31e24;
            color: white;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
        }
        .cart-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1001;
        }
        .cart-overlay.active { display: block; }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #22c55e;
            color: white;
            padding: 12px 24px;
            border-radius: 40px;
            z-index: 1100;
            animation: fadeOut 3s ease;
        }
        @keyframes fadeOut {
            0% { opacity: 1; }
            70% { opacity: 1; }
            100% { opacity: 0; visibility: hidden; }
        }
        @media (max-width: 768px) {
            .cart-sidebar { width: 100%; right: -100%; }
            .section { padding: 20px; }
            .hero h1 { font-size: 32px; }
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo">ET<span>Arduinos</span></div>
    <button class="cart-icon" onclick="toggleCart()">🛒 Carrito (<span id="cart-count">0</span>)</button>
</div>

<div class="nav">
    <a onclick="showSection('inicio')" id="nav-inicio">Inicio</a>
    <a onclick="showSection('productos')" id="nav-productos">Productos</a>
    <a onclick="showSection('nosotros')" id="nav-nosotros">Nosotros</a>
</div>

<div class="hero">
    <h1>ETArduinos</h1>
    <p>Componentes electrónicos de alta calidad para tus proyectos de robótica y automatización</p>
</div>

<!-- Sección Inicio -->
<div id="inicio-section" class="section active">
    <div class="section-title">¿Por qué elegirnos?</div>
    <div class="features">
        <div class="feature-card">
            <div style="font-size: 40px;">🚚</div>
            <h3>Envío rápido</h3>
            <p>Entregas en 24-48 horas en toda Guatemala</p>
        </div>
        <div class="feature-card">
            <div style="font-size: 40px;">✓</div>
            <h3>Calidad garantizada</h3>
            <p>Componentes originales con certificación</p>
        </div>
        <div class="feature-card">
            <div style="font-size: 40px;">🎓</div>
            <h3>Soporte técnico</h3>
            <p>Asesoría especializada post-venta</p>
        </div>
        <div class="feature-card">
            <div style="font-size: 40px;">💰</div>
            <h3>Mejor precio</h3>
            <p>La mejor relación calidad-precio del mercado</p>
        </div>
    </div>
</div>

<!-- Sección Productos -->
<div id="productos-section" class="section">
    <div class="section-title">Nuestros productos</div>
    <div class="products-grid" id="products-container"></div>
</div>

<!-- Sección Nosotros -->
<div id="nosotros-section" class="section">
    <div class="section-title">Sobre ETArduinos</div>
    <div class="about-content">
        <p style="font-size: 18px; line-height: 1.8;">ETArduinos es una empresa guatemalteca fundada en 2016, dedicada a la comercialización de componentes electrónicos, placas Arduino, sensores y kits de robótica. Nuestra misión es impulsar la innovación tecnológica en Guatemala, ofreciendo productos de calidad con el mejor soporte técnico.</p>
        <div style="margin-top: 30px;">
            <h3 style="color: #e31e24;">Misión</h3>
            <p>Proveer componentes electrónicos accesibles y de calidad para estudiantes, hobbystas y profesionales.</p>
            <h3 style="color: #e31e24; margin-top: 20px;">Visión</h3>
            <p>Ser el proveedor líder de electrónica y robótica en Centroamérica para 2028.</p>
        </div>
    </div>
</div>

<div class="footer">
    <p>ETArduinos - Electrónica y Robótica | Guatemala</p>
    <p>© 2026 - Todos los derechos reservados</p>
</div>

<!-- Modal Producto -->
<div id="product-modal" class="modal">
    <div class="modal-content">
        <button class="close-modal" onclick="closeModal()">✕</button>
        <div style="font-size: 64px; margin: 10px;">🔧</div>
        <h2 id="modal-title"></h2>
        <div id="modal-sku" style="color: #999; font-size: 12px;"></div>
        <div class="modal-price" id="modal-price"></div>
        <div class="modal-stock" id="modal-stock"></div>
        <div class="qty-selector">
            <button class="qty-btn" onclick="cambiarQty(-1)">-</button>
            <span class="qty" id="modal-qty">1</span>
            <button class="qty-btn" onclick="cambiarQty(1)">+</button>
        </div>
        <button class="add-to-cart-btn" id="add-to-cart-btn">Agregar al carrito</button>
    </div>
</div>

<!-- Carrito -->
<div class="cart-overlay" id="cart-overlay" onclick="toggleCart()"></div>
<div class="cart-sidebar" id="cart-sidebar">
    <div class="cart-header">
        <h3>Mi carrito</h3>
        <button onclick="toggleCart()" style="background:none; border:none; font-size: 20px;">✕</button>
    </div>
    <div class="cart-items" id="cart-items"></div>
    <div class="cart-footer">
        <div class="cart-total">
            <span>Total</span>
            <span id="cart-total">Q0.00</span>
        </div>
        <button class="checkout-btn" onclick="finalizarCompra()">Continuar al pago</button>
    </div>
</div>

<script>
let productos = [];
let carrito = [];
let productoActual = null;
let cantidadActual = 1;

function showSection(section) {
    // Ocultar todas las secciones
    document.getElementById('inicio-section').classList.remove('active');
    document.getElementById('productos-section').classList.remove('active');
    document.getElementById('nosotros-section').classList.remove('active');
    
    // Quitar clase active de los botones
    document.getElementById('nav-inicio').classList.remove('active');
    document.getElementById('nav-productos').classList.remove('active');
    document.getElementById('nav-nosotros').classList.remove('active');
    
    // Mostrar la sección seleccionada
    document.getElementById(`${section}-section`).classList.add('active');
    document.getElementById(`nav-${section}`).classList.add('active');
}

// Cargar productos
fetch('api_productos.php')
    .then(res => res.json())
    .then(data => {
        productos = data;
        renderProductos();
    });

function renderProductos() {
    const container = document.getElementById('products-container');
    let html = '';
    productos.forEach(p => {
        html += `
            <div class="product-card" onclick="abrirModal(${p.id})">
                <div class="product-image">🔧</div>
                <div class="product-info">
                    <div class="product-title">${p.nombre}</div>
                    <div class="product-price">${parseFloat(p.precio).toFixed(2)}</div>
                    <div class="product-stock">Stock: ${p.stock} unidades</div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

function abrirModal(id) {
    productoActual = productos.find(p => p.id === id);
    cantidadActual = 1;
    document.getElementById('modal-title').innerText = productoActual.nombre;
    document.getElementById('modal-sku').innerText = `SKU: ET-${String(productoActual.id).padStart(4, '0')}`;
    document.getElementById('modal-price').innerHTML = `${parseFloat(productoActual.precio).toFixed(2)}`;
    document.getElementById('modal-stock').innerHTML = `Stock: ${productoActual.stock} unidades`;
    document.getElementById('modal-qty').innerText = '1';
    document.getElementById('product-modal').classList.add('active');
}

function closeModal() {
    document.getElementById('product-modal').classList.remove('active');
}

function cambiarQty(delta) {
    if (!productoActual) return;
    let nueva = cantidadActual + delta;
    if (nueva < 1) nueva = 1;
    if (nueva > productoActual.stock) nueva = productoActual.stock;
    cantidadActual = nueva;
    document.getElementById('modal-qty').innerText = cantidadActual;
}

// Agregar al carrito
document.getElementById('add-to-cart-btn').onclick = () => {
    if (!productoActual) return;
    
    const existente = carrito.find(i => i.id === productoActual.id);
    if (existente) {
        if (existente.cantidad + cantidadActual > productoActual.stock) {
            mostrarToast('No hay suficiente stock');
            return;
        }
        existente.cantidad += cantidadActual;
    } else {
        carrito.push({
            id: productoActual.id,
            nombre: productoActual.nombre,
            precio: productoActual.precio,
            cantidad: cantidadActual
        });
    }
    
    renderCarrito();
    mostrarToast(`${productoActual.nombre} agregado al carrito`);
    closeModal();
};

function renderCarrito() {
    const container = document.getElementById('cart-items');
    const countSpan = document.getElementById('cart-count');
    const totalSpan = document.getElementById('cart-total');
    
    if (carrito.length === 0) {
        container.innerHTML = '<p style="text-align:center; padding:30px; color:#999;">Carrito vacío</p>';
        countSpan.innerText = '0';
        totalSpan.innerText = 'Q0.00';
        return;
    }
    
    let total = 0;
    let html = '';
    carrito.forEach(item => {
        const subtotal = item.precio * item.cantidad;
        total += subtotal;
        html += `
            <div class="cart-item">
                <div class="cart-item-info">
                    <h4>${item.nombre}</h4>
                    <div>Cantidad: ${item.cantidad}</div>
                    <button onclick="eliminarDelCarrito(${item.id})" style="color:#e31e24; background:none; border:none; margin-top:5px; cursor:pointer;">Eliminar</button>
                </div>
                <div class="cart-item-price">Q${subtotal.toFixed(2)}</div>
            </div>
        `;
    });
    
    container.innerHTML = html;
    countSpan.innerText = carrito.reduce((s, i) => s + i.cantidad, 0);
    totalSpan.innerHTML = `Q${total.toFixed(2)}`;
}

function eliminarDelCarrito(id) {
    carrito = carrito.filter(i => i.id !== id);
    renderCarrito();
}

function toggleCart() {
    document.getElementById('cart-sidebar').classList.toggle('open');
    document.getElementById('cart-overlay').classList.toggle('active');
}

function mostrarToast(mensaje) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `✓ ${mensaje}`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

function finalizarCompra() {
    if (carrito.length === 0) {
        mostrarToast('El carrito está vacío');
        return;
    }
    const total = carrito.reduce((s, i) => s + (i.precio * i.cantidad), 0);
    mostrarToast(`Compra simulada. Total: Q${total.toFixed(2)}. ¡Gracias!`);
}

// Inicializar: mostrar Inicio por defecto
showSection('inicio');
</script>
</body>
</html>
