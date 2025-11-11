<?php
// 1. Incluimos la conexión
include 'conexion.php';

// 2. Preparamos la consulta a tu tabla 'producto'
$sql = "SELECT Pr_id, Pr_nombre, Pr_descripcion, Pr_imagen, Pr_precio, Pr_categoria FROM producto WHERE Pr_stock > 0";

$productos_traducidos = [];

try {
    $stmt = $pdo->query($sql);
    
    // 3. Leemos cada fila de la base de datos
    while ($row = $stmt->fetch()) {
        
        // 4. "Traducimos" los nombres de las columnas a lo que el JS espera
        $producto_js = [
            'id'       => $row['Pr_id'],
            'title'    => $row['Pr_nombre'],
            'category' => $row['Pr_categoria'],
            'price'    => (float)$row['Pr_precio'], // Convertir a número
            'image'    => 'img/' . $row['Pr_imagen'], // Asumimos que tienes una carpeta 'img/'
            
            // Campos que tu JS espera pero tu BD no tiene (los dejamos vacíos)
            'colors'   => [], 
            'sizes'    => [],
            'tags'     => [] 
        ];
        
        $productos_traducidos[] = $producto_js;
    }

} catch (PDOException $e) {
    // Manejo de error
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

// 5. Enviamos la lista de productos "traducidos" como un JSON
header('Content-Type: application/json');
echo json_encode($productos_traducidos);
?>