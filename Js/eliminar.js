document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            let formData = new FormData(form);

            fetch("../php/admin/eliminar.php", {
                method: "POST",
                body: formData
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

function mostrarModal(mensaje) {
    const modalBody = document.getElementById("modalMensajeBody");
    modalBody.innerHTML = mensaje;

    const modal = new bootstrap.Modal(document.getElementById("modalMensaje"));
    modal.show();
}