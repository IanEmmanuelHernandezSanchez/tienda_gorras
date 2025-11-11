<?php

$host = 'localhost';      // O 127.0.0.1
$db_name = 'tienda_gorras'; // El nombre de tu base de datos
$db_user = 'root';        // Usuario por defecto de XAMPP
$db_pass = '';            // Contraseña por defecto de XAMPP (vacía)

// Opciones de PDO para el manejo de errores y el tipo de 'fetch'
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";

try {
    // Crear la instancia de PDO
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    
    // Opcional: Si llegas aquí, la conexión fue exitosa.
    // Puedes comentar esta línea más tarde.
    // echo "¡Conexión exitosa a la base de datos!";

} catch (PDOException $e) {
    // Si algo sale mal, capturamos la excepción
    echo "Error de conexión: " . $e->getMessage();
    die(); // Detiene la ejecución del script si no se puede conectar
}

?>