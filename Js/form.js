document.addEventListener('DOMContentLoaded', () => {

    // Identificar el formulario principal
    const formularioPrincipal = document.querySelector('form');

    if (formularioPrincipal) {

        formularioPrincipal.addEventListener('submit', function (e) {
            e.preventDefault(); // Detiene el envío normal del formulario

            // 1. Recolección de Datos de Campos de Texto
            const nombreCompleto = document.querySelector('input[name="num1"]').value;
            const numeroContacto = document.querySelector('input[name="num2"]').value;
            const correo = document.querySelector('input[name="num3"]').value;
            const nroDocumento = document.querySelector('input[name="nm3"]').value;

            // 2. Recolección de Radio Buttons (Distrito)
            const distritoSeleccionado = document.querySelector('input[name="c2"]:checked');
            let distrito = 'No seleccionado';

            // CORRECCIÓN: Usamos nextElementSibling para obtener el texto de la etiqueta <label>
            if (distritoSeleccionado && distritoSeleccionado.nextElementSibling) {
                distrito = distritoSeleccionado.nextElementSibling.textContent.trim();
            }

            // 3. Recolección de Radio Buttons (Grado Instrucción)
            const instruccionSeleccionada = document.querySelector('input[name="opc"]:checked');
            let gradoInstruccion = 'No seleccionado';

            //  CORRECCIÓN: Usamos nextElementSibling para obtener el texto de la etiqueta <label>
            if (instruccionSeleccionada && instruccionSeleccionada.nextElementSibling) {
                gradoInstruccion = instruccionSeleccionada.nextElementSibling.textContent.trim();
            }

            // 4. Recolección de Select (Tipo de Documento)
            const selectDocumento = document.querySelector('select[name="xd"]');
            const tipoDocumento = selectDocumento ? selectDocumento.options[selectDocumento.selectedIndex].text : 'No seleccionado';

            // 5. Construir el mensaje
            const mensaje = `
                --- DATOS DE POSTULACIÓN ---

                Información Personal:
                Nombre: ${nombreCompleto || 'Vacío'}
                Número: ${numeroContacto || 'Vacío'}
                Correo: ${correo || 'Vacío'}
                Lugar de Residencia: ${distrito}

                Educación y Documento:
                Grado Instrucción: ${gradoInstruccion}
                Tipo Documento: ${tipoDocumento}
                Nro Documento: ${nroDocumento || 'Vacío'}

                ¡Gracias por tu postulación!
            `;


            alert(mensaje);
        });

    }
});