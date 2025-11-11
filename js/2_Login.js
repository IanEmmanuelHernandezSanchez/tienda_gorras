document.addEventListener('DOMContentLoaded', function() {
    
    const formulario = document.getElementById('loginForm');
    const mensajeDiv = document.getElementById('mensaje');

    formulario.addEventListener('submit', function(evento) {
        
        evento.preventDefault(); 

        mensajeDiv.textContent = '';
        mensajeDiv.className = '';

        // 1. Recolectar los datos del formulario
        const datos = {
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        };

        // 2. Enviar los datos al backend (PHP)
        fetch('backend/2_Login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(datos)
        })
        .then(response => response.json())
        .then(data => {
            // 3. Manejar la respuesta del servidor
            if (data.status === 'success') {
                // Éxito: Mostrar mensaje y redirigir
                mensajeDiv.textContent = data.message;
                mensajeDiv.classList.add('success');
                
                // Redirigir al inicio después de 1 segundo
                setTimeout(() => {
                    //Aqui es para cambiar y redirigir a la pagina de inicio
                    window.location.href = '0_Inicio.php'; // Te redirige a la página de inicio
                }, 1000);

            } else {
                // Error: Mostrar mensaje de error
                mensajeDiv.textContent = data.message;
                mensajeDiv.classList.add('error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mensajeDiv.textContent = 'Error de conexión. Inténtalo más tarde.';
            mensajeDiv.classList.add('error');
        });
    });
});