document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault(); // evita recargar la página

            let formData = new FormData(form); // ✅ Correcto para enviar archivos
            fetch("../php/admin/modificar.php", {
                method: "POST",
                body: formData // ✅ Correcto
            })

                .then(res => res.text())
                .then(data => {
                    mostrarModal(data);
                    form.reset();
                })
                .catch(err => {
                    mostrarModal("❌ Error: " + err);
                });
        });
    }
});
// ... función mostrarModal
// DEFINICIÓN DE LA FUNCIÓN PARA QUE NO DE ERROR
function mostrarModal(mensaje) {
    // Buscamos si ya existe el modal en el HTML, si no, lo creamos dinámicamente
    let modalExistente = document.getElementById('modalRespuestaDinamico');
    if (!modalExistente) {
        const modalHTML = `
            <div class="modal fade" id="modalRespuestaDinamico" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-4">
                        <div class="modal-header bg-warning border-0 text-dark">
                            <h5 class="modal-title fw-bold">📢 Notificación del Sistema</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center p-4">
                            <p id="modalMensajeTexto" class="fw-semibold text-secondary m-0"></p>
                        </div>
                    </div>
                </div>
            </div>`;
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }

    // Inyectamos el texto que viene desde el PHP
    document.getElementById('modalMensajeTexto').innerHTML = mensaje;

    // Levantamos el modal usando la librería de Bootstrap instalada
    const miModal = new bootstrap.Modal(document.getElementById('modalRespuestaDinamico'));
    miModal.show();
}