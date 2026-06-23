
// Cargar carrito desde localStorage. Esta es la única fuente de verdad.
let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

// Función para guardar carrito en localStorage (usada por ambos JS)
function guardarCarrito() {
    localStorage.setItem('carrito', JSON.stringify(carrito));
}

// Función para mostrar notificaciones (global, usada por ambos JS)
function mostrarNotificacion(mensaje, tipo = 'success') {
    const notificacion = document.createElement('div');
    notificacion.className = 'notificacion';
    notificacion.textContent = mensaje;

    const colorFondo = tipo === 'success' ? '#4CAF50' : '#FF9800';

    notificacion.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${colorFondo};
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 10000;
        font-family: Arial, sans-serif;
        font-size: 14px;
        animation: slideIn 0.3s ease-out;
    `;

    if (!document.querySelector('#notificacion-styles')) {
        const style = document.createElement('style');
        style.id = 'notificacion-styles';
        style.textContent = `
            @keyframes slideIn { from { transform: translateX(400px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
            @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(400px); opacity: 0; } }
        `;
        document.head.appendChild(style);
    }

    document.body.appendChild(notificacion);

    setTimeout(() => {
        notificacion.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            notificacion.remove();
        }, 300);
    }, 3000);
}

// Función para renderizar el carrito
function renderizarCarrito() {
    const listaCarrito = document.getElementById('lista-carrito');
    const carritoVacio = document.getElementById('carrito-vacio');
    const resumenCarrito = document.getElementById('resumen-carrito');

    if (carrito.length === 0) {
        listaCarrito.innerHTML = '';
        carritoVacio.style.display = 'block';
        resumenCarrito.style.display = 'none';
        return;
    }

    carritoVacio.style.display = 'none';
    resumenCarrito.style.display = 'block';

    listaCarrito.innerHTML = '';

    carrito.forEach((producto, index) => {
        const productoDiv = document.createElement('div');
        productoDiv.className = 'producto-item';

        const subtotal = (producto.precio * producto.cantidad).toFixed(2);

        productoDiv.innerHTML = `
            <img src="${producto.imagen}" alt="${producto.nombre}" class="producto-imagen" />
            <div class="producto-info">
                <h3 class="producto-nombre">${producto.nombre}</h3>
                <p class="producto-precio">S/ ${producto.precio.toFixed(2)} c/u</p>
                <div class="producto-cantidad">
                    <span>Cantidad:</span>
                    <div class="contador-carrito">
                        <button class="btn-cantidad btn-menos-carrito" data-index="${index}">-</button>
                        <span class="cantidad-numero">${producto.cantidad}</span>
                        <button class="btn-cantidad btn-mas-carrito" data-index="${index}">+</button>
                    </div>
                </div>
            </div>
            <div class="producto-subtotal">S/ ${subtotal}</div>
            <button class="btn-eliminar" data-index="${index}">🗑️ Eliminar</button>
        `;

        listaCarrito.appendChild(productoDiv);
    });

    agregarEventListeners();
    calcularTotales();
}

// Función para agregar event listeners (EN LA PÁGINA DEL CARRITO)
function agregarEventListeners() {
    // Botones de aumentar cantidad
    document.querySelectorAll('.btn-mas-carrito').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const index = parseInt(e.target.dataset.index);
            if (carrito[index].cantidad < 10) {
                carrito[index].cantidad++;
                guardarCarrito();
                renderizarCarrito();
            } else {
                mostrarNotificacion('Máximo 10 unidades por producto', 'warning');
            }
        });
    });

    // Botones de disminuir cantidad
    document.querySelectorAll('.btn-menos-carrito').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const index = parseInt(e.target.dataset.index);
            if (carrito[index].cantidad > 1) {
                carrito[index].cantidad--;
                guardarCarrito();
                renderizarCarrito();
            } else {
                mostrarNotificacion('Mínimo 1 unidad', 'warning');
            }
        });
    });

    // Botones de eliminar
    document.querySelectorAll('.btn-eliminar').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const index = parseInt(e.target.dataset.index);
            const producto = carrito[index];
            carrito.splice(index, 1);
            guardarCarrito();
            renderizarCarrito();
            mostrarNotificacion(`✓ ${producto.nombre} eliminado del carrito`);
        });
    });
}

// Función para calcular totales
function calcularTotales() {
    const subtotal = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
    const igv = subtotal * 0.18;
    const total = subtotal + igv;

    document.getElementById('subtotal').textContent = `S/ ${subtotal.toFixed(2)}`;
    document.getElementById('igv').textContent = `S/ ${igv.toFixed(2)}`;
    document.getElementById('total').textContent = `S/ ${total.toFixed(2)}`;
}

// Función para vaciar el carrito
function vaciarCarrito() {
    if (confirm('¿Estás seguro de que quieres vaciar el carrito?')) {
        carrito = [];
        guardarCarrito();
        renderizarCarrito();
        mostrarNotificacion('🗑️ Carrito vaciado');
    }
}

// ... (resto del código igual) ...

async function procederPago() {
    if (carrito.length === 0) {
        mostrarNotificacion('El carrito está vacío', 'warning');
        return;
    }

    if (typeof ESTA_LOGUEADO === 'undefined' || ESTA_LOGUEADO === false) {
        const modal = new bootstrap.Modal(document.getElementById('authModal'));
        modal.show();
        return;
    }

    const btnPagar = document.getElementById('btn-pagar');
    if (btnPagar) {
        btnPagar.disabled = true;
        btnPagar.textContent = "Procesando...";
    }

    try {
        // Ajuste de ruta dinámico
        const rutaBase = window.location.pathname.includes('usuario/Websites') ? '../../php/cliente/' : 'php/cliente/';
        const urlAPI = rutaBase + 'procesar_compra.php';

        const respuesta = await fetch(urlAPI, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            // Enviamos el carrito tal cual (ahora sí tiene IDs gracias al fix de contador.js)
            body: JSON.stringify({ carrito: carrito })
        });

        const data = await respuesta.json();

        if (data.success) {
            alert(`🎉 ¡Compra Exitosa!\n\n${data.message}`);

            // Limpiar carrito y localStorage
            carrito = [];
            guardarCarrito();
            renderizarCarrito(); // Refrescar vista

            // Redirigir al home (Opcional, para que siga comprando)
            // window.location.href = '../../index.php'; 
        } else {
            if (data.message === 'login_required') {
                alert("Tu sesión ha expirado.");
                window.location.href = 'login.html';
            } else {
                alert("❌ " + data.message);
            }
        }

    } catch (error) {
        console.error("Error:", error);
        alert("Hubo un error de conexión.");
    } finally {
        if (btnPagar) {
            btnPagar.disabled = false;
            btnPagar.textContent = "Proceder al Pago";
        }
    }
}

function enviarCompraAlBackend() {
    const totalCalculado = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0) * 1.18;

    fetch('../../php/cliente/procesar_compra.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            carrito: carrito,
            total: totalCalculado
        })
    })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert("✅ ¡Compra realizada con éxito! Revisa tu correo.");
                localStorage.removeItem('carrito'); // Borrar localstorage
                window.location.href = '../../index.php'; // Volver al inicio
            } else {
                alert("❌ Error: " + data.message);
            }
        })
        .catch(err => console.error(err));
}

// Event listeners para botones principales (Página de carrito)
const btnVaciar = document.getElementById('btn-vaciar');
const btnPagar = document.getElementById('btn-pagar');

if (btnVaciar) btnVaciar.addEventListener('click', vaciarCarrito);
if (btnPagar) btnPagar.addEventListener('click', procederPago);


// Inicializar el carrito al cargar la página (Solo si estamos en la vista de carrito)
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('lista-carrito')) {
        renderizarCarrito();
    }
    console.log('Carrito cargado:', carrito);
});