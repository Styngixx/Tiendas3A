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