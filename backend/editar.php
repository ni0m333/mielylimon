<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
    exit();
}

require 'conexion.php';

// Recolección y saneamiento de datos
$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
$nombre = trim($_POST['nombre'] ?? '');
$stock = filter_var($_POST['stock'] ?? 0, FILTER_VALIDATE_INT);
$precio = filter_var($_POST['precio'] ?? 0.00, FILTER_VALIDATE_FLOAT);

// Validación de campos
if ($id === false || empty($nombre) || $stock === false || $precio === false || $stock < 0 || $precio <= 0) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Datos de entrada inválidos para la edición."]);
    exit();
}

try {
    $sql = "UPDATE productos SET nombre = :nombre, stock = :stock, precio = :precio WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
    $stmt->bindParam(':precio', $precio);

    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => true, "message" => "Producto ID {$id} actualizado con éxito."]);
    } else {
        // Podría ser que el producto no existe o no se hizo ningún cambio
        echo json_encode(["success" => false, "message" => "No se encontró el producto o no se realizaron cambios."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error al actualizar producto: " . $e->getMessage()]);
}
?>