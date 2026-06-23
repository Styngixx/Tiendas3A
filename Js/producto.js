document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault(); // evita recargar la página

            let formData = new FormData(form);

            fetch("../php/admin/insertar_prod.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.text())
                .then(data => {
                    // Ventana emergente estilo Bootstrap modal
                    mostrarModal(data);
                    form.reset(); // limpia el formulario
                })
                .catch(err => {
                    mostrarModal("❌ Error: " + err);
                });
        });
    }
});

// Función para mostrar modal Bootstrap
function mostrarModal(mensaje) {
    const modalBody = document.getElementById("modalMensajeBody");
    modalBody.textContent = mensaje;

    const modal = new bootstrap.Modal(document.getElementById("modalMensaje"));
    modal.show();
}