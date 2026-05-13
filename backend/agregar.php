<?php
header('Content-Type: application/json');
// Permitir solo peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
    exit();
}

require 'conexion.php';

// Los datos se reciben del body de la solicitud POST
$nombre = trim($_POST['nombre'] ?? '');
$stock = filter_var($_POST['stock'] ?? 0, FILTER_VALIDATE_INT);
$precio = filter_var($_POST['precio'] ?? 0.00, FILTER_VALIDATE_FLOAT);

// Validación de campos
if (empty($nombre) || $stock === false || $precio === false || $stock < 0 || $precio <= 0) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Datos de entrada inválidos. Verifique nombre, stock (>=0) y precio (>0)."]);
    exit();
}

try {
    $sql = "INSERT INTO productos (nombre, stock, precio) VALUES (:nombre, :stock, :precio)";
    $stmt = $pdo->prepare($sql);
    
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
    $stmt->bindParam(':precio', $precio);

    $stmt->execute();

    echo json_encode(["success" => true, "message" => "Producto '{$nombre}' agregado con éxito.", "id" => $pdo->lastInsertId()]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error al agregar producto: " . $e->getMessage()]);
}
?>