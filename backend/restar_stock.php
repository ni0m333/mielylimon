<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
    exit();
}

try {
    require 'conexion.php';

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    if (!$id || !$cantidad || $cantidad <= 0) {
        throw new Exception("Datos inválidos.");
    }

    // 1. Verificar stock actual
    $checkSql = "SELECT stock FROM productos WHERE id = :id";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([':id' => $id]);
    $producto = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        throw new Exception("Producto no encontrado.");
    }

    $stockActual = (int)$producto['stock'];

    if ($stockActual < $cantidad) {
        throw new Exception("Stock insuficiente. Tienes $stockActual y quieres restar $cantidad.");
    }

    // 2. Realizar la resta
    $updateSql = "UPDATE productos SET stock = stock - :cantidad WHERE id = :id";
    $updateStmt = $pdo->prepare($updateSql);
    $updateStmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
    $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($updateStmt->execute()) {
        echo json_encode(["success" => true, "message" => "Stock descontado exitosamente."]);
    } else {
        throw new Exception("Error al actualizar la base de datos.");
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>