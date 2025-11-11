<?php
// 1. Incluimos nuestra conexión
include 'conexion.php';

// 2. Variables para la respuesta JSON
header('Content-Type: application/json');
$respuesta = ['status' => 'error', 'message' => 'Un error inesperado.'];

// 3. Verificamos que sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 4. Leemos los datos JSON que enviará el frontend
    $datos = json_decode(file_get_contents("php://input"));

    // 5. Validamos que tengamos los datos básicos de registro
    // ¡Añadimos la dirección!
    if (!isset($datos->nombre) || !isset($datos->email) || !isset($datos->password) || !isset($datos->telefono) || !isset($datos->direccion)) { // <-- CAMBIO 1
        $respuesta['message'] = 'Todos los campos (nombre, email, contraseña, teléfono y dirección) son obligatorios.'; // <-- CAMBIO 2
    } else {
        $nombre = $datos->nombre;
        $email = $datos->email;
        $telefono = $datos->telefono; 
        $direccion = $datos->direccion; // <-- CAMBIO 3
        $password_hasheada = password_hash($datos->password, PASSWORD_DEFAULT);

        // ---
        // 6. ¡AQUÍ ESTÁ EL CAMBIO!
        // Adaptamos la consulta para incluir el teléfono Y la dirección
        // ---
        $sql = "INSERT INTO cliente (C_nombre, C_correo, C_password, C_telefono, C_direccion) VALUES (?, ?, ?, ?, ?)"; // <-- CAMBIO 4
        
        try {
            $stmt = $pdo->prepare($sql);
            
            // 7. Ejecutamos la consulta con tus datos (incluyendo teléfono y dirección)
            if ($stmt->execute([$nombre, $email, $password_hasheada, $telefono, $direccion])) { // <-- CAMBIO 5
                $respuesta['status'] = 'success';
                $respuesta['message'] = '¡Registrado con éxito!';
            } else {
                $respuesta['message'] = 'Error al registrar.';
            }

        } catch (PDOException $e) {
            // 8. Manejamos error de email duplicado
            if ($e->errorInfo[1] == 1062) {
                $respuesta['message'] = 'El correo electrónico ya está registrado.';
            } else {
                $respuesta['message'] = 'Error de base de datos: ' . $e->getMessage();
            }
        }
    }
} else {
    $respuesta['message'] = 'Método de solicitud no válido.';
}

// 9. Enviamos la respuesta JSON al frontend
echo json_encode($respuesta);

?>