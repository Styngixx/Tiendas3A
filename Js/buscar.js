document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault(); // evita recargar la página

            let formData = new FormData(form);

            fetch("../php/admin/buscar.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.text())
                .then(data => {
                    mostrarModal(data);
                    form.reset(); // limpia el formulario si quieres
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
    modalBody.innerHTML = mensaje; // usamos innerHTML porque puede traer listas <ul><li>

    const modal = new bootstrap.Modal(document.getElementById("modalMensaje"));
    modal.show();
}