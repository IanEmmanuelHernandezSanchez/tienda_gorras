<?php
// 1. Incluimos la conexión
include 'conexion.php';

// 2. Preparamos la respuesta JSON
header('Content-Type: application/json');
$respuesta = ['status' => 'error', 'message' => 'Producto no encontrado.'];

// 3. Verificamos que nos hayan enviado un ID por la URL
if (!isset($_GET['id'])) {
    $respuesta['message'] = 'No se proporcionó ID.';
    echo json_encode($respuesta);
    exit;
}

$id_producto = $_GET['id'];

// 4. Preparamos la consulta (¡Usamos consultas preparadas para seguridad!)
$sql = "SELECT Pr_id, Pr_nombre, Pr_descripcion, Pr_imagen, Pr_precio, Pr_stock, Pr_categoria 
        FROM producto 
        WHERE Pr_id = ?";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_producto]);
    $producto = $stmt->fetch(); // fetch() obtiene solo una fila

    // 5. Verificamos si encontramos el producto
    if ($producto) {
        
        // 6. "Traducimos" los nombres (igual que en el catálogo)
        $producto_js = [
            'id'          => $producto['Pr_id'],
            'title'       => $producto['Pr_nombre'],
            'description' => $producto['Pr_descripcion'],
            'image'       => 'img/' . $producto['Pr_imagen'], // Asumimos /img/
            'price'       => (float)$producto['Pr_precio'],
            'stock'       => (int)$producto['Pr_stock'],
            'category'    => $producto['Pr_categoria'],
            // Dejamos estos vacíos
            'reviews' => [],
            'recommendations' => []
        ];

        // 7. Enviamos la respuesta de éxito con el producto
        $respuesta['status'] = 'success';
        $respuesta['data'] = $producto_js;
        unset($respuesta['message']); // Quitamos el mensaje de error

    }
    // Si no se encontró, se envía el JSON de error del inicio

} catch (PDOException $e) {
    $respuesta['message'] = 'Error de base de datos: ' . $e->getMessage();
}

// 8. Enviamos la respuesta JSON final
echo json_encode($respuesta);
?>