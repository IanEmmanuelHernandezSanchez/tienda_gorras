<?php
// ¡MUY IMPORTANTE! Esto debe ir ANTES de cualquier
// otra cosa, incluso espacios en blanco.
session_start(); 

// 1. Incluimos nuestra conexión
include 'conexion.php';

// 2. Variables para la respuesta JSON
header('Content-Type: application/json');
$respuesta = ['status' => 'error', 'message' => 'Email o contraseña incorrectos.'];

// 3. Verificamos que sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 4. Leemos los datos JSON que enviará el frontend
    $datos = json_decode(file_get_contents("php://input"));

    // 5. Validamos que tengamos los datos
    if (!isset($datos->email) || !isset($datos->password)) {
        $respuesta['message'] = 'Todos los campos son obligatorios.';
    } else {
        $email = $datos->email;
        $password_enviada = $datos->password;

        // 6. Buscamos al cliente por su email
        $sql = "SELECT C_id, C_nombre, C_password FROM cliente WHERE C_correo = ?";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);
            $cliente = $stmt->fetch(); // fetch() obtiene solo una fila

            // 7. Verificamos si el cliente existe Y si la contraseña es correcta
            if ($cliente && password_verify($password_enviada, $cliente['C_password'])) {
                
                // ¡Contraseña correcta! Iniciamos la sesión.
                
                // 8. Regeneramos el ID de sesión por seguridad
                session_regenerate_id(true);

                // 9. Guardamos los datos del cliente en la sesión
                $_SESSION['cliente_id'] = $cliente['C_id'];
                $_SESSION['cliente_nombre'] = $cliente['C_nombre'];
                
                // 10. Enviamos respuesta de éxito
                $respuesta['status'] = 'success';
                $respuesta['message'] = '¡Inicio de sesión exitoso!';

            } else {
                // Si el cliente no existe o la contraseña es incorrecta,
                // enviamos el mensaje de error genérico (Paso 2).
                // No le decimos al atacante QUÉ está mal (si el email o la pass).
            }

        } catch (PDOException $e) {
            $respuesta['message'] = 'Error de base de datos: ' . $e->getMessage();
        }
    }
} else {
    $respuesta['message'] = 'Método de solicitud no válido.';
}

// 11. Enviamos la respuesta JSON final
echo json_encode($respuesta);
?>