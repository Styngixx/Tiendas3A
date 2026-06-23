// =======================================================
// Archivo: Js/contador.js (CORREGIDO PARA NUEVO DISEÑO)
// =======================================================

function obtenerInfoProducto(card) {
    // 1. Buscamos por la clase .card-title (ya no es un h3 fijo)
    const nombreElement = card.querySelector('.card-title');
    const nombre = nombreElement ? nombreElement.textContent.trim() : "Producto sin nombre";

    // 2. Buscamos el precio
    const precioElement = card.querySelector('.precio');
    let precio = 0;
    if (precioElement) {
        const precioTexto = precioElement.textContent;
        // Limpiamos 'S/' y espacios para obtener el número
        precio = parseFloat(precioTexto.replace('S/', '').trim().split(' ')[0]);
    }

    // 3. Buscamos la imagen
    const imgElement = card.querySelector('img');
    const imagen = imgElement ? imgElement.src : '';

    // 4. Capturamos el ID del botón (Vital para la BD)
    const btn = card.querySelector('.btn-agregar');
    const id = btn ? btn.getAttribute('data-id') : null;

    return { id, nombre, precio, imagen };
}

function inicializarContadores() {
    // 🟢 CAMBIO IMPORTANTE: Ahora seleccionamos la clase general '.producto-card'
    const cards = document.querySelectorAll('.producto-card');

    if (cards.length === 0) {
        console.warn("No se encontraron tarjetas de productos. Revisa las clases en index.php");
        return;
    }

    cards.forEach(card => {
        const btnMenos = card.querySelector('.btn-menos');
        const btnMas = card.querySelector('.btn-mas');
        const btnAgregar = card.querySelector('.btn-agregar');
        const cantidadSpan = card.querySelector('.cantidad');

        let cantidad = 0;

        // Aseguramos que los botones estén habilitados
        if (btnMenos) btnMenos.disabled = false; // Se activará solo al sumar
        if (btnMas) btnMas.disabled = false;
        if (btnAgregar) btnAgregar.disabled = false; // Se activa al tener cantidad > 0

        // --- Botón (+) ---
        if (btnMas) {
            btnMas.addEventListener('click', () => {
                if (cantidad < 20) { // Subí el límite un poco
                    cantidad++;
                    cantidadSpan.textContent = cantidad;
                } else {
                    mostrarNotificacion('Máximo stock alcanzado', 'warning');
                }
            });
        }

        // --- Botón (-) ---
        if (btnMenos) {
            btnMenos.addEventListener('click', () => {
                if (cantidad > 0) {
                    cantidad--;
                    cantidadSpan.textContent = cantidad;
                }
            });
        }

        // --- Botón AGREGAR ---
        if (btnAgregar) {
            btnAgregar.addEventListener('click', () => {
                if (cantidad > 0) {
                    const producto = obtenerInfoProducto(card);

                    if (!producto.id) {
                        console.error("Error: Producto sin ID", producto);
                        mostrarNotificacion('Error del sistema: Falta ID del producto', 'error');
                        return;
                    }

                    // Lógica de carrito (buscar si existe o agregar nuevo)
                    const productoExistente = carrito.find(item => item.id === producto.id);

                    if (productoExistente) {
                        const nuevaCantidad = productoExistente.cantidad + cantidad;
                        // Validación simple de stock máximo por pedido
                        if (nuevaCantidad > 20) {
                            mostrarNotificacion('Límite de unidades alcanzado', 'warning');
                            return;
                        }
                        productoExistente.cantidad = nuevaCantidad;
                    } else {
                        carrito.push({
                            id: producto.id,
                            nombre: producto.nombre,
                            precio: producto.precio,
                            cantidad: cantidad,
                            imagen: producto.imagen
                        });
                    }

                    mostrarNotificacion(`✓ ${cantidad} ${producto.nombre} agregado(s)`);

                    // Resetear visual
                    cantidad = 0;
                    cantidadSpan.textContent = cantidad;

                    // Guardar
                    guardarCarrito();
                } else {
                    mostrarNotificacion('⚠️ Selecciona al menos 1 unidad', 'warning');
                }
            });
        }
    });
}

// Inicializar
document.addEventListener('DOMContentLoaded', () => {
    inicializarContadores();
});