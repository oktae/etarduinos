<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETArduinos - Finalizar compra</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
            color: #1a1a1a;
        }
        .header {
            background: #1a1a1a;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo { font-size: 24px; font-weight: 700; color: white; }
        .logo span { color: #e31e24; }
        .back-btn {
            background: #333;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 30px;
            cursor: pointer;
            text-decoration: none;
        }
        .payment-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .payment-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .payment-card h3 {
            margin-bottom: 20px;
            color: #1a1a1a;
            border-bottom: 2px solid #e31e24;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .payment-methods {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .method-option {
            flex: 1;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .method-option.selected {
            border-color: #e31e24;
            background: #fff5f5;
        }
        .transport-option {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .transport-option.selected {
            border-color: #e31e24;
            background: #fff5f5;
        }
        .order-summary {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 20px;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .order-total {
            display: flex;
            justify-content: space-between;
            font-size: 20px;
            font-weight: 700;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #e31e24;
        }
        .btn-confirm {
            background: #22c55e;
            color: white;
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 40px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
        }
        .footer {
            background: #1a1a1a;
            color: #888;
            text-align: center;
            padding: 30px;
            margin-top: 40px;
        }
        @media (max-width: 768px) {
            .payment-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo">ET<span>Arduinos</span></div>
    <a href="index.php" class="back-btn">← Volver a la tienda</a>
</div>

<div class="payment-container">
    <div class="payment-grid">
        <!-- Columna izquierda: Datos y pago -->
        <div>
            <div class="payment-card">
                <h3>Datos de facturación</h3>
                <div class="form-group">
                    <label>Nombre completo</label>
                    <input type="text" id="nombre" placeholder="Juan Pérez">
                </div>
                <div class="form-group">
                    <label>Correo electrónico</label>
                    <input type="email" id="email" placeholder="cliente@ejemplo.com">
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="tel" id="telefono" placeholder="12345678">
                </div>
                <div class="form-group">
                    <label>Dirección</label>
                    <input type="text" id="direccion" placeholder="Dirección completa">
                </div>
            </div>

            <div class="payment-card">
                <h3>Método de pago</h3>
                <div class="payment-methods">
                    <div class="method-option" onclick="selectMetodo('tarjeta')" id="metodo-tarjeta">
                        <div></div>
                        <div>Tarjeta</div>
                    </div>
                    <div class="method-option" onclick="selectMetodo('transferencia')" id="metodo-transferencia">
                        <div></div>
                        <div>Transferencia</div>
                    </div>
                    <div class="method-option" onclick="selectMetodo('efectivo')" id="metodo-efectivo">
                        <div></div>
                        <div>Efectivo contra entrega</div>
                    </div>
                </div>
                
                <div id="tarjeta-datos" style="display: none;">
                    <div class="form-group">
                        <label>Número de tarjeta</label>
                        <input type="text" id="card-number" placeholder="4242 4242 4242 4242" maxlength="19">
                    </div>
                    <div class="form-group">
                        <label>Nombre del titular</label>
                        <input type="text" id="card-name" placeholder="Como aparece en la tarjeta">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Fecha expiración</label>
                            <input type="text" id="card-expiry" placeholder="MM/AA" maxlength="5">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="password" id="card-cvv" placeholder="123" maxlength="4">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna derecha: Resumen y envío -->
        <div>
            <div class="payment-card">
                <h3>Método de envío</h3>
                <div class="transport-option" onclick="selectTransporte('domicilio')" id="trans-domicilio">
                    <div></div>
                    <div>
                        <strong>Envío a domicilio</strong><br>
                        <span style="font-size: 12px; color: #666;">Entrega en 24-48 horas</span>
                    </div>
                    <div style="margin-left: auto; font-weight: bold;">Q35.00</div>
                </div>
                <div class="transport-option" onclick="selectTransporte('oficina')" id="trans-oficina">
                    <div></div>
                    <div>
                        <strong>Recoger en oficina</strong><br>
                        <span style="font-size: 12px; color: #666;">Centro de la ciudad</span>
                    </div>
                    <div style="margin-left: auto; font-weight: bold; color: #22c55e;">Gratis</div>
                </div>
            </div>

            <div class="order-summary">
                <h3>Resumen del pedido</h3>
                <div id="resumen-items"></div>
                <div class="order-total">
                    <span>Total</span>
                    <span id="resumen-total">Q0.00</span>
                </div>
                <button class="btn-confirm" onclick="confirmarPedido()">Confirmar pedido</button>
                <p style="font-size: 12px; color: #999; text-align: center; margin-top: 15px;">Demo educativa - Simulación de compra</p>
            </div>
        </div>
    </div>
</div>

<div class="footer">
    <p>ETArduinos - Electrónica y Robótica | Guatemala</p>
    <p>© 2026 - Todos los derechos reservados</p>
</div>

<script>
let carrito = [];
let metodoSeleccionado = 'tarjeta';
let transporteSeleccionado = 'domicilio';

// Cargar carrito desde sessionStorage
const carritoStorage = sessionStorage.getItem('carrito');
if (carritoStorage) {
    carrito = JSON.parse(carritoStorage);
}

function selectMetodo(metodo) {
    metodoSeleccionado = metodo;
    document.querySelectorAll('.method-option').forEach(opt => opt.classList.remove('selected'));
    document.getElementById(`metodo-${metodo}`).classList.add('selected');
    document.getElementById('tarjeta-datos').style.display = metodo === 'tarjeta' ? 'block' : 'none';
}

function selectTransporte(transporte) {
    transporteSeleccionado = transporte;
    document.querySelectorAll('.transport-option').forEach(opt => opt.classList.remove('selected'));
    document.getElementById(`trans-${transporte}`).classList.add('selected');
    actualizarResumen();
}

function actualizarResumen() {
    const subtotal = carrito.reduce((s, i) => s + (i.precio * i.cantidad), 0);
    let envio = transporteSeleccionado === 'domicilio' ? 35 : 0;
    const total = subtotal + envio;
    
    let html = '';
    carrito.forEach(item => {
        html += `<div class="order-item">
            <div>${item.nombre} x ${item.cantidad}</div>
            <div>Q${(item.precio * item.cantidad).toFixed(2)}</div>
        </div>`;
    });
    html += `<div class="order-item" style="color:#666;">
        <div>Envío</div>
        <div>${envio === 0 ? 'Gratis' : `Q${envio.toFixed(2)}`}</div>
    </div>`;
    
    document.getElementById('resumen-items').innerHTML = html;
    document.getElementById('resumen-total').innerHTML = `Q${total.toFixed(2)}`;
}

function confirmarPedido() {
    const nombre = document.getElementById('nombre').value;
    const email = document.getElementById('email').value;
    const telefono = document.getElementById('telefono').value;
    
    if (!nombre || !email || !telefono) {
        alert('Complete todos los datos de facturación');
        return;
    }
    
    if (metodoSeleccionado === 'tarjeta') {
        const numero = document.getElementById('card-number').value;
        const titular = document.getElementById('card-name').value;
        if (!numero || !titular) {
            alert('Complete los datos de la tarjeta');
            return;
        }
        if (numero.replace(/\s/g, '').length < 15) {
            alert('Número de tarjeta inválido');
            return;
        }
    }
    
    const subtotal = carrito.reduce((s, i) => s + (i.precio * i.cantidad), 0);
    let envio = transporteSeleccionado === 'domicilio' ? 35 : 0;
    const total = subtotal + envio;
    
    let metodoTexto = '';
    if (metodoSeleccionado === 'tarjeta') metodoTexto = 'Tarjeta de crédito';
    else if (metodoSeleccionado === 'transferencia') metodoTexto = 'Transferencia bancaria';
    else metodoTexto = 'Efectivo contra entrega';
    
    let transporteTexto = transporteSeleccionado === 'domicilio' ? 'Envío a domicilio' : 'Recoger en oficina';
    
    alert(` Pedido confirmado!\n\nCliente: ${nombre}\nTotal: Q${total.toFixed(2)}\nMétodo de pago: ${metodoTexto}\nMétodo de envío: ${transporteTexto}\n\nGracias por su compra en ETArduinos.`);
    
    // Limpiar carrito en sessionStorage
    sessionStorage.removeItem('carrito');
    window.location.href = 'index.php';
}

actualizarResumen();
</script>
</body>
</html>
