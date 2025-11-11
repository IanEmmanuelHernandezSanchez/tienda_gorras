// 1. Esperar a que todo el HTML esté cargado
document.addEventListener('DOMContentLoaded', function() {
    
    // 2. Encontrar el formulario por su ID
    // (Tendremos que añadir este ID al HTML)
    const formulario = document.getElementById('registroForm');

    // 3. Encontrar el 'div' donde mostraremos mensajes
    const mensajeDiv = document.getElementById('mensaje');

    // 4. Añadir un "escuchador" para el evento 'submit'
    formulario.addEventListener('submit', function(evento) {
        
        // 5. Prevenir que el formulario se envíe de la forma tradicional
        evento.preventDefault(); 

        // 6. Limpiar mensajes anteriores
        mensajeDiv.textContent = '';
        mensajeDiv.className = '';

        // 7. Recolectar los datos del formulario
        const datos = {
            nombre: document.getElementById('nombre').value,
            email: document.getElementById('email').value,
            telefono: document.getElementById('telefono').value,
            password: document.getElementById('password').value,
            direccion: document.getElementById('direccion').value
        };

        // 8. Enviar los datos al backend (PHP) usando fetch
        fetch('backend/1_Registro.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json' // Decirle a PHP que estamos enviando JSON
            },
            body: JSON.stringify(datos) // Convertir nuestro objeto JS a un string JSON
        })
        .then(response => response.json()) // Esperar la respuesta y convertirla de JSON a objeto JS
        .then(data => {
            // 9. Mostrar la respuesta del servidor (PHP)
            if (data.status === 'success') {
                // Éxito
                mensajeDiv.textContent = data.message;
                mensajeDiv.classList.add('success'); // (Para estilos CSS)
                formulario.reset(); // Limpiar el formulario
            } else {
                // Error
                mensajeDiv.textContent = data.message;
                mensajeDiv.classList.add('error'); // (Para estilos CSS)
            }
        })
        .catch(error => {
            // 10. Mostrar error de conexión
            console.error('Error:', error);
            mensajeDiv.textContent = 'Error de conexión. Inténtalo más tarde.';
            mensajeDiv.classList.add('error');
        });
    });
});